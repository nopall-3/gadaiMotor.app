@extends('templates.app')

@section('content')

<style>
    :root {
        --peg-green: #1a7f1a;
        --peg-green-dark: #136013;
        --peg-gold: #d4a017;
        --peg-gold-dark: #b68b13;
    }

    .btn-primary {
        background-color: var(--peg-green);
        border-color: var(--peg-green);
    }
    .btn-primary:hover {
        background-color: var(--peg-green-dark);
        border-color: var(--peg-green-dark);
    }

    .btn-secondary {
        background-color: var(--peg-gold);
        border-color: var(--peg-gold);
        color: black;
    }
    .btn-secondary:hover {
        background-color: var(--peg-gold-dark);
        border-color: var(--peg-gold-dark);
        color: black;
    }

    .container {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }

    h4 {
        color: var(--peg-green);
        font-weight: bold;
    }
</style>

<div class="container mt-4">
    <h4>Tambah Data Nasabah</h4>

    <form action="{{ route('staff.dataNasabah.store') }}" method="POST">
        @csrf

        <div class="form-group mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" placeholder="nama lengkap" value="{{ old('name') }}">
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="form-group mb-3">
            <label>Email</label>
            <input type="text" name="email" class="form-control" placeholder="email aktif" value="{{ old('email') }}">
            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="form-group mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control" placeholder="contoh: 08123456789" value="{{ old('no_hp') }}">
            @error('no_hp') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="form-group mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="minimal 6 karakter">
            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
        </div>


        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('staff.dataNasabah.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>

    </form>
</div>

@endsection
