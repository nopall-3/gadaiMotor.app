<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }
        th {
            background: #eee;
        }
        img {
            width: 70px;
            height: 70px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<h2 style="text-align:center; margin-bottom:15px;">Daftar Respon Pengajuan</h2>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Merek Motor</th>
            <th>Tahun</th>
            <th>No Polisi</th>
            <th>No Mesin</th>
            <th>Foto</th>
            <th>Status</th>
            <th>Nilai Taksiran</th>
            <th>Lokasi</th>
            <th>Penyerahan</th>
            <th>Jatuh Tempo</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($respon as $i => $item)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $item->user->name }}</td>
            <td>{{ $item->user->email }}</td>
            <td>{{ $item->motor_merk }}</td>
            <td>{{ $item->tahun }}</td>
            <td>{{ $item->no_polisi }}</td>
            <td>{{ $item->no_mesin }}</td>
            <td>
                @if ($item->foto_motor)
                    <img src="{{ public_path('storage/'.$item->foto_motor) }}" alt="">
                @else
                    -
                @endif
            </td>
            <td>{{ $item->status }}</td>
            <td>Rp. {{ number_format($item->nilai_taksiran, 0, ',', '.') }}</td>
            <td>{{ $item->lokasi }}</td>
            <td>{{ $item->tanggal_penyerahan }}</td>
            <td>{{ $item->tanggal_jatuh_tempo }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
