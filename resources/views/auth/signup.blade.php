<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Gadai Motor</title>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(135deg, #0b3d2e, #004d40);
            font-family: 'Roboto', sans-serif;
            min-height: 100vh;
        }

        form {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
            padding: 40px;
        }

        .btn-primary {
            background-color: #0b9444;
            border: none;
        }

        .btn-primary:hover {
            background-color: #0a7a39;
        }

        .form-label {
            color: #0b3d2e;
            font-weight: 500;
        }

        .alert-danger {
            background-color: #ffdddd;
            color: #b00020;
            border: none;
        }

        a {
            color: #0b9444;
            text-decoration: none;
            font-weight: 500;
        }

        a:hover {
            text-decoration: underline;
        }

        h2 {
            text-align: center;
            color: #0b3d2e;
            font-weight: 700;
            margin-bottom: 30px;
        }
    </style>
</head>

<body>
    <form class="w-50 d-block mx-auto my-5" method="POST" action="{{ route('signup_sendData') }}">
        <h2>Daftar Akun Gadai Motor</h2>

        @if (Session::get('failed'))
            <div class="alert alert-danger my-3">{{ Session::get('failed') }}</div>
        @endif
        @csrf

        <div class="row mb-4">
            <div class="col">
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
                <div data-mdb-input-init class="form-outline">
                    <input type="text" id="name" class="form-control" @error('name') is-invalid @enderror name="name" />
                    <label class="form-label" for="form3Example1">Nama Lengkap</label>
                </div>
            </div>
            <div class="col">
                @error('no_hp')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
                <div data-mdb-input-init class="form-outline">
                    <input type="number" id="number" class="form-control" @error('no_hp') is-invalid @enderror
                        name="no_hp" />
                    <label class="form-label" for="form3Example2">Nomor Handphone</label>
                </div>
            </div>
        </div>

        @error('email')
            <small class="text-danger">{{ $message }}</small>
        @enderror
        <div data-mdb-input-init class="form-outline mb-4">
            <input type="email" id="email" class="form-control" @error('email') is-invalid @enderror
                name="email" />
            <label class="form-label" for="form3Example3">Alamat Email</label>
        </div>

        @error('password')
            <small class="text-danger">{{ $message }}</small>
        @enderror
        <div data-mdb-input-init class="form-outline mb-4">
            <input type="password" id="password" class="form-control" @error('password') is-invalid @enderror
                name="password" />
            <label class="form-label" for="form3Example4">Kata Sandi</label>
        </div>

        <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block">Daftar Sekarang</button>

        <div class="text-center mt-3">
            <a href="{{ route('home') }}"><i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda</a>
        </div>
    </form>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>
</body>

</html>
