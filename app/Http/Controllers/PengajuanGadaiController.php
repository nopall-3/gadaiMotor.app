<?php

namespace App\Http\Controllers;

use App\Models\PengajuanGadai;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\HttpKernel\Event\ViewEvent;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Console\Command\DumpCompletionCommand;
use App\Exports\ResponPengajuanExport;
    use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class PengajuanGadaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pengajuan_gadai = PengajuanGadai::where('user_id', Auth::id())->get();
        return view('user.Pengajuan_gadai.index', compact('pengajuan_gadai'));
    }

    public function dataRespon()
    {
        $respon =  pengajuanGadai::with('user')->orderBy('created_at', 'DESC')->get();
        return view('admin.respon.index', compact('respon'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.Pengajuan_gadai.create');
    }




    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'merk' => 'required|string|max:100',
            'tahun' => 'required|integer|max:' . date('Y'),
            'no_polisi' => 'required|string|max:15|regex:/^[a-z]{1,2}\s[0-9]{1,4}\s[A-Z]{1,3}$/i',
            // [
            //     'required',
            //     'string',
            //     'max:15',
            //     'regex:/^[A-Z]{1,2}\s[0-9]{1,4}\s[A-Z]{1,3}$/i'
            // ],
            'no_mesin' => 'required|string|max:50',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'no_polisi.regex' => 'Format Nomor Polisi tidak valid. Contoh: B 1234 ABC.',
            'tahun.max' => 'Tahun produksi motor tidak boleh lebih dari tahun sekarang (' . date('Y') . ').',
            'foto.max' => 'Ukuran foto maksimal adalah 2MB.'
        ]);

        // Simpan foto ke storage/app/public/motor_photos
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('motor_photos', 'public');
        }

        // Simpan data ke database
        $createData = PengajuanGadai::create([
            'user_id' => Auth::id(),
            'motor_merk' => $validatedData['merk'],
            'tahun' => $validatedData['tahun'],
            'no_polisi' => strtoupper($validatedData['no_polisi']),
            'no_mesin' => strtoupper($validatedData['no_mesin']),
            'foto_motor' => $path, // langsung pakai $path
            'status' => 'diajukan',
        ]);

        if ($createData) {
            return redirect()->route('user.ajukan_gadai.index')
                ->with('success', 'Pengajuan gada   i motor Anda berhasil dikirim dan sedang dalam proses review.');
        } else {
            return redirect()->back()->with('error', 'Gagal menyimpan pengajuan gadai. Silahkan coba lagi.');
        }
    }

    public function terima(Request $request, $id)
    {
        $request->validate([
            'nilai_taksiran' => 'required|numeric|min:0',
            'lokasi' => 'required|string',
            'tanggal_penyerahan' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date',

        ]);

        $gadai = PengajuanGadai::where('id', $id)->firstOrFail();
        $gadai->update([
            'status' => 'diterima',
            'nilai_taksiran' => $request->nilai_taksiran,
            'lokasi' => $request->lokasi,
            'tanggal_penyerahan' => $request->tanggal_penyerahan,
            'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,


        ]);

        return back()->with('success', 'Pengajuan diterima');
    }

    public function tolak(Request $request, $id)
    {
        $request->validate([
            'alasan' => 'required|string'
        ]);

        $gadai = PengajuanGadai::where('id', $id)->firstOrFail();

        $gadai->update([
            'status' => 'ditolak',
            'catatan_petugas' => 'Alasan: ' . $request->alasan
        ]);

        return back()->with('success', 'Pengajuan ditolak');
    }

    public function updateRespone(Request $request, $id)
    {
        $request->validate([
            'nilai_taksiran' => 'required|numeric|min:0',
            'lokasi' => 'required|string',
            'tanggal_penyerahan' => 'required|date',
        ]);

        $gadai = PengajuanGadai::where('id', $id)->firstOrFail();

        $gadai->update([
            'nilai_taksiran' => $request->nilai_taksiran,
            'lokasi' => $request->lokasi,
            'tanggal_penyerahan' => $request->tanggal_penyerahan,
        ]);

        return back()->with('success', 'Respon berhasil diperbarui');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $pengajuanGadai = PengajuanGadai::find($id);
        return view('user.Pengajuan_gadai.edit', compact('pengajuanGadai'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'motor_merk' => 'required',
            'tahun' => 'required|numeric',
            'no_polisi' => 'required',
            'no_mesin' => 'required',
            'foto_motor' => 'nullable|mimes:jpg,jpeg,png,webp',
        ], [
            'motor_merk.required' => 'merek motor harus diisi',
            'tahun.required' => 'tahun harus diisi',
            'no_polisi.required' => 'nomor polisi harus diisi',
            'no_mesin.required' => 'nomor mesin harus diisi',
            'foto_motor.mimes' => 'foto harus jpg/png/jpeg/webp',
        ]);

        $pengajuan = PengajuanGadai::findOrFail($id);

        // cek jika ada foto baru
        if ($request->hasFile('foto_motor')) {

            if ($pengajuan->foto_motor && Storage::exists('public/' . $pengajuan->foto_motor)) {
                Storage::delete('public/' . $pengajuan->foto_motor);
            }

            $foto = $request->file('foto_motor');
            $namaFile = Str::random(10) . "-motor." . $foto->getClientOriginalExtension();
            $path = $foto->storeAs("pengajuan", $namaFile, "public");

            $pengajuan->foto_motor = $path;
        }

        $pengajuan->motor_merk = $request->motor_merk;
        $pengajuan->tahun = $request->tahun;
        $pengajuan->no_polisi = $request->no_polisi;
        $pengajuan->no_mesin = $request->no_mesin;

        if ($pengajuan->save()) {
            return redirect()->route('user.ajukan_gadai.index')
                ->with('success', 'berhasil memperbarui pengajuan');
        }

        return back()->with('error', 'gagal memperbarui data');
    }



    public function editPengajuan($id)
    {
        $data = PengajuanGadai::with('user')->findOrFail($id);
        return view('staff.pengajuanGadai.edit', compact('data'));
    }

    public function updatePengajuan(Request $request, $id)
    {
        $request->validate([
            'motor_merk' => 'required',
            'tahun' => 'required|numeric',
            'no_polisi' => 'required',
            'no_mesin' => 'required',

            // data user
            'name'  => 'required|min:3',
            'email' => 'required|email',

            // foto
            'foto_motor' => 'nullable|mimes:jpg,jpeg,png,webp',
        ], [
            'motor_merk.required' => 'merek motor harus diisi',
            'tahun.required' => 'tahun harus diisi',
            'no_polisi.required' => 'nomor polisi harus diisi',
            'no_mesin.required' => 'nomor mesin harus diisi',
            'foto_motor.mimes' => 'foto harus jpg/png/jpeg/webp',
        ]);

        // ambil pengajuan beserta user-nya
        $pengajuan = PengajuanGadai::with('user')->findOrFail($id);

        // jika ada foto baru
        if ($request->hasFile('foto_motor')) {

            if ($pengajuan->foto_motor && Storage::exists('public/' . $pengajuan->foto_motor)) {
                Storage::delete('public/' . $pengajuan->foto_motor);
            }

            $foto = $request->file('foto_motor');
            $namaFile = Str::random(10) . "-motor." . $foto->getClientOriginalExtension();
            $path = $foto->storeAs("pengajuan", $namaFile, "public");

            $pengajuan->update([
                'foto_motor' => $path
            ]);
        }

        // update data pengajuan gadai
        $pengajuan->update([
            'motor_merk' => $request->motor_merk,
            'tahun'      => $request->tahun,
            'no_polisi'  => $request->no_polisi,
            'no_mesin'   => $request->no_mesin,
        ]);
        $pengajuan->user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('staff.pengajuanGadai.index')
            ->with('success', 'data pengajuan berhasil diperbarui');
    }

    public function exportExcel()
    {
        return Excel::download(new ResponPengajuanExport, 'respon_pengajuan.xlsx');
    }



    public function exportPdf()
    {
        $respon = PengajuanGadai::with('user')->get();

        $pdf = PDF::loadView('admin.respon.pdf', compact('respon'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('respon_pengajuan.pdf');
    }






    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        PengajuanGadai::where('id', $id)->delete();
        return redirect()->route('user.ajukan_gadai.index')->with('success', 'berhasil menghapus data');
    }

    public function seeResponse()
    {
        $data = PengajuanGadai::with('user')->orderBy('created_at', 'DESC')->get();
        return view('staff.pengajuanGadai.response', compact('data'));
    }

    public function delete($id)
    {
        PengajuanGadai::where('id', $id)->delete();
        return redirect()->route('staff.pengajuanGadai.index')->with('success', 'berhasil menghapus data');
    }

    public function pengajuanGadai()
    {
        $data = PengajuanGadai::with('user')->orderBy('created_at', 'DESC')->get();
        return view('staff.pengajuanGadai.index', compact('data'));
    }
}
