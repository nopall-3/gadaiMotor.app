@extends('templates.app')
@section('content')
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <!-- Card Container untuk Estetika -->
                <div class="card shadow-lg p-4">
                    <div class="card-body">
                        <h2 class="card-title text-center mb-4 text-success fw-bold">
                            Ajukan Gadai Motor Anda
                        </h2>
                        <p class="text-center text-muted mb-5">
                            Silakan isi detail motor yang ingin Anda ajukan untuk gadai.
                        </p>

                        <form action="{{ route('user.ajukan_gadai.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Baris 1: Merek Motor & Tahun -->
                            <div class="row mb-4">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <label for="merk" class="form-label fw-bold">Merek Motor</label>
                                    <input type="text" name="merk" id="merk"
                                        class="form-control form-control-lg @error('merk') is-invalid @enderror"
                                        placeholder="Contoh: Honda Beat, Yamaha NMAX">
                                    @error('merk')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="tahun" class="form-label fw-bold">Tahun Produksi</label>
                                    <input type="number" name="tahun" id="tahun"
                                        class="form-control form-control-lg @error('tahun') is-invalid @enderror"
                                        placeholder="Contoh: 2021">
                                    @error('tahun')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- Baris 2: Nomor Polisi & Nomor Mesin -->
                            <div class="row mb-4">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <label for="no_polisi" class="form-label fw-bold">Nomor Polisi</label>
                                    <input type="text" name="no_polisi" id="no_polisi" maxlength="15"
                                        class="form-control form-control-lg @error('no_polisi') is-invalid @enderror"
                                        placeholder="Contoh: B 1234 ABC">
                                    {{-- CATATAN: Error no_polis yang di-check di sini salah, seharusnya 'no_polisi' --}}
                                    @error('no_polisi')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="no_mesin" class="form-label fw-bold">Nomor Mesin</label>
                                    <input type="text" name="no_mesin" id="no_mesin"
                                        class="form-control form-control-lg @error('no_mesin') is-invalid @enderror"
                                        placeholder="Kode mesin unik">
                                    @error('no_mesin')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- Baris 3: Foto Motor -->
                            <div class="mb-5">
                                <label for="foto" class="form-label fw-bold">Foto Motor</label>
                                <input type="file" name="foto" id="foto"
                                    class="form-control form-control-lg @error('foto') is-invalid @enderror">
                                <small class="text-muted">Upload gambar motor yang jelas untuk mempercepat taksiran.</small>
                                @error('foto')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Tombol Kirim -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success btn-lg shadow-sm">
                                    Kirim Pengajuan Gadai
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
