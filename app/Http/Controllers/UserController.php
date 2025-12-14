<?php

namespace App\Http\Controllers;

use App\Exports\UserExport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Facades\Excel;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        return view('staff.user.index', compact('users'));
    }

    public function dataUser()
    {
        $users = User::all();
        return view('admin.user.index', compact('users'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|min:3',
            'no_hp'      => 'required|numeric|digits_between:10,15',
            'email'      => 'required|email:dns|unique:users,email',
            'password'       => 'required|min:8'
        ], [
            'name.required'   => 'Nama harus diisi.',
            'name.min'        => 'Nama harus terdiri dari minimal 3 karakter.',
            'no_hp'    => 'Nomer hp harus diisi.',
            'no_hp.numeric' => 'Nomer hp harus diisi dengan angka',
            'no_hp.digits_between' => 'Nomer hp minimal 10-15 angka',
            'email.required'      => 'Email harus diisi.',
            'email.email'         => 'Format email tidak valid.',
            'email.unique'        => 'Email sudah digunakan.',
            'password.required'     => 'Password harus diisi.',
            'password.min'          => 'Password harus terdiri dari minimal 8 karakter.',
        ]);

        $createData = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'no_hp'    => $request->no_hp,
            'password' => Hash::make($request->password),
            'role'     => 'user'
        ]);

        if ($createData) {
            return redirect()->route('auth.login')->with('success', 'Berhasil membuat akun, silahkan login');
        } else {
            return redirect()->route('auth.signup')->with('failed', 'Gagal memproses data!, silahkan coba lagi');
        }
    }

    public function authentication(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ], [
            'email.required' => 'Email harus diisi',
            'password.required' => 'Password harus diisi',
        ]);

        $data = $request->only(['email', 'password']);
        if (Auth::attempt($data)) {
            if (Auth::user()->role == 'staff') {
                return redirect()->route('staff.dashboard')->with('success', 'berhasil login ');
            } elseif (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'berhasil login ');
            } else {
                return redirect()->route('home')->with('success', 'berhasil login ');
            }
        } else {
            return redirect()->back()->with('error', 'gagal pastikan email dan password benar');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('logout', 'anda telah logout, silahkan login kembalu');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('staff.user.create');
    }

    public function tambah()
    {
        return view('admin.user.create');
    }




    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'no_hp'    => 'required|min:10|max:15',
            'password' => 'required|min:6',
        ]);

        $createData = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'password' => bcrypt($request->password),
        ]);

        if ($createData) {
            return redirect()->route('staff.dataNasabah.index')->with('success', 'berhasil menambahkan data nasabah');
        } else {
            return redirect()->back()->with('error', 'gagal menambahkan data nasabah');
        }
    }

    public function kirim(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'no_hp'    => 'required|min:10|max:15',
            'password' => 'required|min:6',
        ]);

        $createData = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'role' => 'staff',
            'password' => bcrypt($request->password),
        ]);

        if ($createData) {
            return redirect()->route('admin.user.index')->with('success', 'berhasil menambahkan data nasabah');
        } else {
            return redirect()->back()->with('error', 'gagal menambahkan data nasabah');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = User::find($id);
        return view('staff.user.edit', compact('user'));
    }

    public function editData($id)
    {
        $user = User::find($id);
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $id,
            'no_hp' => 'required|min:10|max:15',
        ]);
        $updateData = User::where('id', $id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
        ]);
        if ($updateData) {
            return redirect()->route('staff.dataNasabah.index')->with('success', 'Berhasil mengubah data');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
        }



        // $user = User::findOrFail($id);

        // $request->validate([
        //     'name' => 'required|string|max:100',
        //     'email' => 'required|email|unique:users,email,' . $id,
        //     'no_hp' => 'required|min:10|max:15',
        // ]);

        // $data = [
        //     'name' => $request->name,
        //     'email' => $request->email,
        //     'no_hp' => $request->no_hp,
        // ];

        // if ($request->password) {
        //     $request->validate([
        //         'password' => 'min:6'
        //     ]);
        //     $data['password'] = bcrypt($request->password);
        // }

        // $user->update($data);

        // return redirect()->route('staff.nasabah.index')->with('success', 'Data nasabah berhasil diperbarui');
    }

    public function updateData(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $id,
            'no_hp' => 'required|min:10|max:15',
        ]);
        $updateData = User::where('id', $id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
        ]);
        if ($updateData) {
            return redirect()->route('admin.user.index')->with('success', 'Berhasil mengubah data');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        User::where('id', $id)->delete();
        return redirect()->route('staff.dataNasabah.index')->with('success', 'berhasil menghapus data');
    }

    public function delete($id)
    {
        User::where('id', $id)->delete();
        return redirect()->route('admin.user.index')->with('success', 'berhasil menghapus data');
    }

    public function trash()
    {
        $dataNasabahTrash = User::onlyTrashed()->get();
        return view('staff.user.trash', compact('dataNasabahTrash'));
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->find($id);
        $user->restore();
        return redirect()->route('staff.dataNasabah.index')->with('success', 'berhasil mengembalikan data');
    }

    public function deletePermanent($id)
    {
        $user = User::onlyTrashed()->find($id);
        $user->forceDelete();
        return redirect()->back()->with('success', 'berhasil menghapus data seutuhnya');
    }

    public function sampah()
    {
        $dataUserTrash = User::onlyTrashed()->get();
        return view('admin.user.trash', compact('dataUserTrash'));
    }

    public function kembalikan($id)
    {
        $user = User::onlyTrashed()->find($id);
        $user->restore();
        return redirect()->route('admin.user.index')->with('success', 'berhasil mengembalikan data');
    }

    public function hapusPermanent($id)
    {
        $user = User::onlyTrashed()->find($id);
        $user->forceDelete();
        return redirect()->route('admin.user.trash')->with('success', 'berhasil menghapus data seutuhnya');
    }

    public function export()
    {
        $fileName = 'data-film.xlsx';
        return Excel::download(new UserExport, $fileName);;
    }
}
