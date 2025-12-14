@extends('templates.app')

@section('content')
    <div class="container mt-5">
        {{-- Pesan Sesi --}}
        @if (Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ Session::get('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (Session::get('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ Session::get('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="d-flex justify-content-end gap-2 my-3">
            <a href="{{ route('admin.respon.exportExcel') }}" class="btn btn-secondary">Export (.xslx)</a>
            <a href="{{ route('admin.respon.exportPdf')}}" class="btn btn-primary">Export (.pdf)</a>
        </div>

        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white py-3">
                <h4 class="mb-0 fw-bold">Daftar Respon Pengajuan</h4>
            </div>
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover table-striped table-bordered align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col" class="text-center">#</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Email</th>
                                <th scope="col">Merek Motor</th>
                                <th scope="col">Tahun</th>
                                <th scope="col">Nomor Polisi</th>
                                <th scope="col">Nomor Mesin</th>
                                <th scope="col" class="text-center">Foto Motor</th>
                                <th scope="col" class="text-center">Status</th>
                                <th scope="col" class="text-center">Nilai Taksiran</th>
                                <th scope="col" class="text-center">Lokasi</th>
                                <th scope="col" class="text-center">Tanggal Penyerahan</th>
                                <th scope="col" class="text-center">Tanggal Jatuh Tempo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($respon as $index => $item)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>{{ $item->user->name }}</td>
                                        <td>{{ $item->user->email }} </td>
                                        <td>{{ $item->motor_merk }}</td>
                                        <td>{{ $item->tahun }}</td>
                                        <td>{{ $item->no_polisi }}</td>
                                        <td>{{ $item->no_mesin }}</td>
                                        <td class="text-center">
                                            @if ($item->foto_motor)
                                                <img src="{{ asset('storage/' . $item->foto_motor) }}"
                                                    alt="Foto {{ $item->motor_merk }}" class="img-thumbnail rounded"
                                                    width="100" height="100" style="object-fit: cover;">
                                            @else
                                                <span class="text-muted small">Tidak ada foto</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            {{-- Logika Status, diasumsikan nilai yang disimpan di DB adalah 'pending', 'approved', 'rejected' --}}
                                            @if ($item->status == 'diajukan')
                                                <span class="badge bg-warning text-dark px-3 py-2 fw-bold">diajukan</span>
                                            @elseif ($item->status == 'diterima')
                                                <span class="badge bg-success px-3 py-2 fw-bold">Disetujui</span>
                                            @elseif ($item->status == 'ditolak')
                                                <span class="badge bg-danger px-3 py-2 fw-bold">Ditolak</span>
                                            @else
                                                <span
                                                    class="badge bg-secondary px-3 py-2 fw-bold">{{ $item->status }}</span>
                                            @endif
                                        </td>
                                        <td>Rp. {{ number_format($item['nilai_taksiran'], 0, ',', '.') }}</td>
                                        <td>{{ $item->lokasi }}</td>
                                        <td>{{ $item->tanggal_penyerahan }}</td>
                                        <td>{{ $item->tanggal_jatuh_tempo }}</td>
                                    </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection
