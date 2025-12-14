<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>gadaiMotor.app</title>

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Bootstrap & MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f6fa;
        }

        .navbar {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .05);
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            padding: 10px 14px;
            border-radius: 6px;
            transition: 0.25s;
        }

        .navbar-nav .nav-link:hover {
            background: #e7f5e5;
            color: #2e7d32 !important;
        }

        .navbar-nav .active {
            background: #2e7d32;
            color: white !important;
        }

        .btn-login {
            padding: 7px 20px;
            font-weight: 600;
        }

        .btn-register {
            padding: 7px 20px;
            font-weight: 600;
        }

        footer {
            margin-top: 50px;
            background: white;
            padding: 25px 0;
            text-align: center;
            color: #777;
            font-size: 14px;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, .05);
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">

            <!-- Brand -->
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('home') }}">
                <i class="fa-solid fa-scale-balanced me-2" style="color:rgb(118, 196, 0); font-size:22px;"></i>
                gadaiMotor.app
            </a>

            <!-- Toggle -->
            <button data-mdb-collapse-init class="navbar-toggler" type="button" data-mdb-target="#navbarNav">
                <i class="fas fa-bars"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <!-- Left -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                    @if (Auth::check())

                        @if (Auth::user()->role == 'staff')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}"
                                    href="{{ route('staff.dashboard') }}">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('staff.pengajuanGadai.index') ? 'active' : '' }}"
                                    href="{{ route('staff.pengajuanGadai.index') }}">Pengajuan Gadai</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('staff.dataNasabah.index') ? 'active' : '' }}"
                                    href="{{ route('staff.dataNasabah.index') }}">Data Nasabah</a>
                            </li>
                        @elseif(Auth::user()->role == 'admin')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                                    href="{{ route('admin.dashboard') }}">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.respon.index') ? 'active' : '' }}"
                                    href="{{ route('admin.respon.index') }}">Data Respon</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.user.index') ? 'active' : '' }}"
                                    href="{{ route('admin.user.index') }}">Data User</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                                    href="{{ route('home') }}">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('user.ajukan_gadai.index') ? 'active' : '' }}"
                                    href="{{ route('user.ajukan_gadai.index') }}">Ajukan Gadai</a>
                            </li>
                        @endif
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                                href="{{ route('home') }}">Dashboard</a>
                        </li>
                    @endif

                </ul>

                <!-- Right -->
                <div class="d-flex align-items-center">

                    @if (Auth::check())
                        <a href="{{ route('logout') }}" class="text-danger fw-bold ms-3">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </a>
                    @else
                        <a href="{{ route('auth.login') }}" class="btn btn-light border btn-login me-2">Login</a>
                        <a href="{{ route('auth.signup') }}" class="btn btn-success btn-register">Sign Up</a>
                    @endif

                </div>

            </div>

        </div>
    </nav>

    <!-- CONTENT -->
    @yield('content')


    <!-- FOOTER -->


    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @stack('script')
</body>

</html>
