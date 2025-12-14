@extends('templates.app')

@section('content')
    <style>
        /* warna tema pegadaian motor */
        :root {
            --peg-green: #1a7f1a;
            --peg-green-dark: #136013;
            --peg-gold: #d4a017;
            --peg-gold-dark: #b68b13;
            --danger-red: #b30000;
            --danger-red-dark: #7a0000;
            --soft-bg: #f4f9f4;
        }

        body {
            background-color: var(--soft-bg);
        }

        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        h5.text-center {
            color: var(--peg-green);
            font-weight: bold;
        }

        .btn-primary {
            background-color: var(--peg-green);
            border-color: var(--peg-green);
        }

        .btn-primary:hover {
            background-color: var(--peg-green-dark);
            border-color: var(--peg-green-dark);
        }

        .btn-success {
            background-color: var(--peg-green);
            border-color: var(--peg-green);
        }

        .btn-secondary {
            background-color: var(--peg-gold);
            border-color: var(--peg-gold);
            color: black;
            font-weight: 500;
        }

        .btn-secondary:hover {
            background-color: var(--peg-gold-dark);
            border-color: var(--peg-gold-dark);
            color: black;
        }

        .btn-danger {
            background-color: var(--danger-red);
            border-color: var(--danger-red);
        }

        .btn-danger:hover {
            background-color: var(--danger-red-dark);
            border-color: var(--danger-red-dark);
        }

        table {
            background: white;
        }

        table thead th {
            background-color: var(--peg-green);
            color: white;
            text-transform: capitalize;
        }

        table tr:nth-child(even) {
            background-color: #f8f8f8;
        }

        .alert-success {
            background-color: var(--peg-green);
            border: none;
            color: white;
            font-weight: 500;
        }
    </style>


    <div class="container my-3">

        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.user.export') }}" class="btn btn-secondary mt-4">Export (.xslx)</a>
            <a href="{{ route('admin.user.create') }}" class="btn btn-success mt-4">Tambah Data</a>
            <a href="{{ route('admin.user.trash') }}" class="btn btn-primary mt-4">Data Sampah</a>
        </div>

        <h5 class="text-center mt-3">Data Nasabah</h5>

        <table class="table table-bordered" id="usersTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>name</th>
                    <th>Email</th>
                    <th>Number</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($users as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['email'] }}</td>
                        <td>{{ $item['no_hp'] }}</td>

                        <td class="text-center">
                            @if ($item['role'] == 'user')
                                <span class="badge badge-primary">Nasabah</span>
                            @elseif ($item['role'] == 'staff')
                                <span class="badge badge-success">Staff</span>
                            @else
                                <span class="badge badge-danger">Admin</span>
                            @endif
                        </td>

                        <td class="d-flex gap-2">
                            <a href="{{ route('admin.user.edit', ['id' => $item['id']]) }}"
                                class="btn btn-secondary">Edit</a>
                            <form action="{{ route('admin.user.delete', ['id' => $item['id']]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>

    </div>
@endsection
