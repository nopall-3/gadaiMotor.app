<?php

namespace App\Exports;

use App\Models\PengajuanGadai;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ResponPengajuanExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return PengajuanGadai::with('user')
            ->where('status', 'diterima')
            ->get()
            ->map(function ($item) {

                $fotoUrl = $item->foto
                    ? url('storage/'.$item->foto)
                    : '-';

                return [
                    'Nama'              => $item->user->name,
                    'Email'             => $item->user->email,
                    'Merek Motor'       => $item->motor_merk,
                    'Tahun'             => $item->tahun,
                    'Nomor Polisi'      => $item->no_polisi,
                    'Nomor Mesin'       => $item->no_mesin,
                    'Nilai Taksiran'    => $item->nilai_taksiran,
                    'Lokasi'            => $item->lokasi,
                    'Tanggal Penyerahan'=> $item->tanggal_penyerahan?->format('d/m/Y'),
                    'Status'            => $item->status,
                    'Foto Motor'        => $fotoUrl,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Email',
            'Merek Motor',
            'Tahun',
            'Nomor Polisi',
            'Nomor Mesin',
            'Nilai Taksiran',
            'Lokasi',
            'Tanggal Penyerahan',
            'Status',
            'Foto Motor'
        ];
    }
}
