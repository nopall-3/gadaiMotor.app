@extends('templates.app')
@section('content')
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">

                <div class="card shadow-lg p-4">
                    <div class="card-body">

                        <h2 class="card-title text-center mb-4 text-success fw-bold">
                            Edit Pengajuan
                        </h2>

                        <p class="text-center text-muted mb-5">
                            Silakan perbarui data pengajuan motor anda.
                        </p>

                        <form action="{{ route('user.ajukan_gadai.update', $pengajuanGadai->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- Baris 1: Merek Motor & Tahun -->
                            <div class="row mb-4">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <label class="form-label fw-bold">Merek Motor</label>
                                    <input type="text" name="motor_merk"
                                           class="form-control form-control-lg @error('merk') is-invalid @enderror"
                                           value="{{ old('merk', $pengajuanGadai->motor_merk) }}"
                                           placeholder="Contoh: Honda Beat, Yamaha NMAX">
                                    @error('merk') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Tahun Produksi</label>
                                    <input type="number" name="tahun"
                                           class="form-control form-control-lg @error('tahun') is-invalid @enderror"
                                           value="{{ old('tahun', $pengajuanGadai->tahun) }}"
                                           placeholder="Contoh: 2021">
                                    @error('tahun') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>

                            <!-- Baris 2 -->
                            <div class="row mb-4">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <label class="form-label fw-bold">Nomor Polisi</label>
                                    <input type="text" name="no_polisi" maxlength="15"
                                           class="form-control form-control-lg @error('no_polisi') is-invalid @enderror"
                                           value="{{ old('no_polisi', $pengajuanGadai->no_polisi) }}"
                                           placeholder="Contoh: B 1234 ABC">
                                    @error('no_polisi') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Nomor Mesin</label>
                                    <input type="text" name="no_mesin"
                                           class="form-control form-control-lg @error('no_mesin') is-invalid @enderror"
                                           value="{{ old('no_mesin', $pengajuanGadai->no_mesin) }}"
                                           placeholder="Kode mesin unik">
                                    @error('no_mesin') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>

                            <!-- Foto -->
                            <div class="mb-5">
                                <label class="form-label fw-bold">Foto Motor</label>
                                <input type="file" name="foto_motor"
                                       class="form-control form-control-lg @error('foto') is-invalid @enderror">
                                <small class="text-muted">Upload jika ingin mengganti foto lama.</small>

                                @if($pengajuanGadai->foto)
                                    <div class="mt-3">
                                        <p class="fw-bold">Foto saat ini:</p>
                                        <img src="{{ asset('storage/' . $pengajuanGadai->foto_motor) }}" width="200">
                                    </div>
                                @endif

                                @error('foto') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <!-- Submit -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success btn-lg shadow-sm">
                                    Simpan Perubahan
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
