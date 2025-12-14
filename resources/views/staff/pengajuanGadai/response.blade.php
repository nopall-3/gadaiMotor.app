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
                                <th scope="col" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $index => $item)
                                @if ($item->status == 'diterima')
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
                                        <td>{{ $item->tanggal_penyerahan->format('d/m/Y') }}</td>
                                        <td>{{ $item->tanggal_jatuh_tempo }}</td>
                                        <td class="d-flex">
                                            <button class="btn btn-secondary" data-bs-toggle="modal"
                                                data-bs-target="#modalUpdate{{ $item->id }}">
                                                Ubah Response
                                            </button>
                                        </td>
                                    </tr>

                                    {{-- modal update respon --}}
                                    <div class="modal fade" id="modalUpdate{{ $item->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">

                                                <form action="{{ route('staff.pengajuanGadai.updateRespon', $item->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')

                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Ubah Respon Pengajuan</h5>
                                                        <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <div class="modal-body">

                                                        <div class="mb-3">
                                                            <label class="form-label">Nilai Taksiran</label>
                                                            <input type="number" class="form-control" name="nilai_taksiran"
                                                                value="{{ $item->nilai_taksiran }}" required>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label">Lokasi</label>
                                                            <input type="text" class="form-control" name="lokasi"
                                                                value="{{ $item->lokasi }}" required>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label">Tanggal Penyerahan</label>
                                                            <input type="date" class="form-control"
                                                                name="tanggal_penyerahan"
                                                                value="{{ $item->tanggal_penyerahan?->format('Y-m-d') }}"
                                                                required>
                                                        </div>

                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-success">Simpan
                                                            Perubahan</button>
                                                    </div>

                                                </form>

                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="d-flex mt-3 justify-content-end gap-2">

            <div class="">
                <a href="{{ route('staff.pengajuanGadai.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
@endsection
