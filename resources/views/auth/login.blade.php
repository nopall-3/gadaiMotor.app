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
    <form class="w-50 d-block mx-auto my-5" method="POST" action="{{ Route('auth') }}">
        @csrf
        @if (Session::get('success'))
            <div class="alert alert-success my-3">
                {{ Session::get('success') }}
            </div>
        @endif
        @if (session::get('ok'))
            <div class="alert alert-succes">{{ session::get('ok') }}</div>
        @endif
        @if (session::get('error'))
            <div class="alert alert-danger">{{ session::get('error') }}</div>
        @endif


        <!-- Email input -->
        @error('email')
            <small class="text-danger">{{ $message }}</small>
        @enderror
        <div data-mdb-input-init class="form-outline mb-4">
            <input type="email" id="form1Example1" class="form-control @error('email') is-invalid @enderror"
                name="email" />
            <label class="form-label" for="form1Example1">Email address</label>
        </div>

        <!-- Password input -->
        @error('password')
            <small class="text-danger">{{ $message }}</small>
        @enderror
        <div data-mdb-input-init class="form-outline mb-4">
            <input type="password" id="form1Example2" class="form-control @error('password') is-invalid @enderror"
                name="password" />
            <label class="form-label" for="form1Example2">Password</label>
        </div>

        <!-- Submit button -->
        <button data-mdb-ripple-init type="submit" class="btn btn-success btn-block">LOGIN</button>
        <div class="text-center mt-3">
            <a href="{{ route('home') }}">Kembali</a>
        </div>
    </form>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>
</body>

</html>
