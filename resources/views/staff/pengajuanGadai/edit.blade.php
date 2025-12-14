@extends('templates.app')

@section('content')
<div class="container">
    <h4>edit pengajuan gadai</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form action="{{ route('staff.pengajuanGadai.update', $data->id) }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card p-3 mb-3">
            <h6>data user</h6>
            <div class="mb-3">
                <label class="form-label">nama</label>
                <input type="text" name="name"
                       class="form-control"
                       value="{{ old('name', $data->user->name) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">email</label>
                <input type="email" name="email"
                       class="form-control"
                       value="{{ old('email', $data->user->email) }}">
            </div>
        </div>

        <div class="card p-3">
            <h6>data pengajuan</h6>

            <div class="mb-3">
                <label class="form-label">merek motor</label>
                <input type="text" name="motor_merk"
                       class="form-control"
                       value="{{ old('motor_merk', $data->motor_merk) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">tahun</label>
                <input type="number" name="tahun"
                       class="form-control"
                       value="{{ old('tahun', $data->tahun) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">nomor polisi</label>
                <input type="text" name="no_polisi"
                       class="form-control"
                       value="{{ old('no_polisi', $data->no_polisi) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">nomor mesin</label>
                <input type="text" name="no_mesin"
                       class="form-control"
                       value="{{ old('no_mesin', $data->no_mesin) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">foto motor saat ini</label><br>
                @if($data->foto_motor)
                    <img src="{{ asset('storage/' . $data->foto_motor) }}"
                         alt="foto motor"
                         style="width: 150px; height: auto; border-radius: 6px;">
                @else
                    <p class="text-muted">tidak ada foto</p>
                @endif
            </div>

            <div class="mb-3">
                <label class="form-label">upload foto motor baru</label>
                <input type="file" name="foto_motor" class="form-control">
            </div>  

        </div>

        <button type="submit" class="btn btn-primary mt-3">
            simpan perubahan
        </button>
    </form>
</div>
@endsection
