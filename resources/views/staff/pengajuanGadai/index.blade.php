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
                <h4 class="mb-0 fw-bold">Daftar Pengajuan Gadai Motor</h4>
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
                                <th scope="col" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $index => $item)
                                @if ($item->status == 'diajukan'|| $item->status == 'ditolak')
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
                                        <td class="d-flex gap-2">
                                            @if ($item->status == 'diajukan')
                                                <button class="btn btn-success" data-bs-toggle="modal"
                                                    data-bs-target="#modalTerima{{ $item->id }}">
                                                    Terima
                                                </button>

                                                <button class="btn btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#modalTolak{{ $item->id }}">
                                                    Tolak
                                                </button>
                                                <a href="{{ route('staff.pengajuanGadai.edit', $item->id) }}"
                                                    class="btn btn-warning">
                                                    update
                                                </a>
                                            @elseif ($item->status == 'ditolak')
                                                <form action="{{ route('staff.pengajuanGadai.delete', $item->id) }}"
                                                    method="POST" style="display:inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-outline-danger">Hapus</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endif

                                {{-- modal terima --}}
                                <div class="modal fade" id="modalTerima{{ $item->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">

                                            <form action="{{ route('staff.pengajuanGadai.terima', $item->id) }}"
                                                method="POST">
                                                @csrf

                                                <div class="modal-header">
                                                    <h5 class="modal-title">Terima Pengajuan</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">

                                                    <div class="mb-3">
                                                        <label>Nilai Taksiran</label>
                                                        <input type="number" name="nilai_taksiran" class="form-control"
                                                            required>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label>Lokasi</label>
                                                        <input type="text" name="lokasi" class="form-control" required>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label>Tanggal Penyerahan</label>
                                                        <input type="date" name="tanggal_penyerahan" class="form-control"
                                                            required>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label>tanggal jatuh tempo</label>
                                                        <input type="date" name="tanggal_jatuh_tempo" class="form-control"
                                                            required>
                                                    </div>

                                                </div>

                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-success">Konfirmasi</button>
                                                </div>

                                            </form>

                                        </div>
                                    </div>
                                </div>

                                {{-- modal tolak --}}
                                <div class="modal fade" id="modalTolak{{ $item->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">

                                            <form action="{{ route('staff.pengajuanGadai.tolak', $item->id) }}"
                                                method="POST">
                                                @csrf

                                                <div class="modal-header">
                                                    <h5 class="modal-title">Tolak Pengajuan</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label>Alasan Penolakan</label>
                                                        <textarea name="alasan" class="form-control" required></textarea>
                                                    </div>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-danger">Tolak</button>
                                                </div>

                                            </form>

                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-end mt-3">
            <a href="{{ route('staff.pengajuanGadai.response') }}" class="btn btn-primary">Response</a>
        </div>
    </div>
@endsection
