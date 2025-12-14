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
    <h4>Edit Data Nasabah</h4>

    <form action="{{ route('staff.dataNasabah.update', $user->id ) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control"
                value="{{ old('name', $user->name) }}">
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="form-group mb-3">
            <label>Email</label>
            <input type="text" name="email" class="form-control"
                value="{{ old('email', $user->email) }}">
            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="form-group mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control"
                value="{{ old('no_hp', $user->no_hp) }}">
            @error('no_hp') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="form-group mb-3">
            <label>Password (opsional)</label>
            <input type="password" name="password" class="form-control" placeholder="isi jika ingin mengganti">
            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('staff.dataNasabah.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Perbarui</button>
        </div>

    </form>
</div>

@endsection
