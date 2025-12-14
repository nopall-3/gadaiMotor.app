@extends('templates.app')
@section('content')

@if (Session::get('success'))
<div class="alert alert-success shadow-sm border-0 mt-3 mx-4 animate__animated animate__fadeInDown">
    <b>Selamat datang, {{ Auth::user()->name }}</b> — {{ Session::get('success') }}
</div>
@endif

<style>
    /* Hero Section */
    .hero-caption {
        backdrop-filter: blur(6px);
        background: rgba(0, 0, 0, 0.45);
        border-radius: 14px;
        padding: 14px 22px;
        animation: fadeUp .9s ease-in-out;
    }
    .hero-title {
        font-size: 2.2rem;
        font-weight: 700;
        letter-spacing: 1px;
    }
    .hero-desc {
        font-size: 1.05rem;
        opacity: .9;
    }
    .hero-img {
        height: 450px;
        object-fit: cover;
        filter: brightness(80%);
    }
    .gradient-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to bottom, rgba(0,0,0,0.25), rgba(0,0,0,0.7));
    }

    @keyframes fadeUp {
        from { transform: translateY(25px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    /* Card Animations */
    .fade-card {
        opacity: 0;
        transform: translateY(20px);
        animation: fadeCard .8s ease-out forwards;
    }
    @keyframes fadeCard {
        to { opacity: 1; transform: translateY(0); }
    }

    /* Footer */
    .footer-area {
        background: #0E1E18;
        color: #fff;
        padding: 40px 20px;
    }
    .footer-area a {
        color: #d4ffd1;
        text-decoration: none;
    }
    .footer-area a:hover {
        color: #ffffff;
    }
</style>

<!-- Hero Section -->
<div class="my-4 mx-4">

    <h2 class="text-center text-bolde">Dashboard Petugas</h2>
    <div id="carouselHero" class="carousel slide shadow-lg rounded-4 overflow-hidden" data-mdb-ride="carousel">

        <div class="carousel-inner">

            <div class="carousel-item active position-relative">
                <div class="gradient-overlay"></div>
                <img src="https://bucket.pegadaian.co.id/cms-webcorp-bucket/cmgg8h5e0000r01pb24yk73ae.png"
                    class="d-block w-100 hero-img">
                <div class="carousel-caption d-none d-md-block hero-caption">
                    <h5 class="hero-title">Proses Gadai Cepat dan Aman</h5>
                    <p class="hero-desc">Ajukan gadai motor dengan mudah melalui aplikasi ini.</p>
                </div>
            </div>

            <div class="carousel-item position-relative">
                <div class="gradient-overlay"></div>
                <img src="https://bucket.pegadaian.co.id/cms-webcorp-bucket/cmfyxp86x000a1gsk6yqr6608.png"
                    class="d-block w-100 hero-img">
                <div class="carousel-caption d-none d-md-block hero-caption">
                    <h5 class="hero-title">Transparan dan Terpercaya</h5>
                    <p class="hero-desc">Setiap proses dipantau langsung oleh petugas profesional.</p>
                </div>
            </div>

            <div class="carousel-item position-relative">
                <div class="gradient-overlay"></div>
                <img src="https://bucket.pegadaian.co.id/cms-webcorp-bucket/cmgg8h5e0000r01pb24yk73ae.png"
                    class="d-block w-100 hero-img">
                <div class="carousel-caption d-none d-md-block hero-caption">
                    <h5 class="hero-title">Solusi Keuangan Praktis</h5>
                    <p class="hero-desc">Bantuan dana cepat untuk kebutuhan mendesak.</p>
                </div>
            </div>

        </div>

        <button class="carousel-control-prev" type="button" data-mdb-target="#carouselHero" data-mdb-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-mdb-target="#carouselHero" data-mdb-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

    </div>
</div>

<!-- Section Fitur Utama -->
<div class="container my-5">
    <h3 class="fw-bold text-center mb-4">Layanan Utama</h3>

    <div class="row g-4">

        <div class="col-md-4 fade-card" style="animation-delay:.1s">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="fa-solid fa-motorcycle text-success"></i> Ajukan Gadai</h5>
                    <p>Ajukan gadai motor dengan proses cepat dan persyaratan sederhana.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 fade-card" style="animation-delay:.2s">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="fa-solid fa-chart-line text-success"></i> Pantau Status</h5>
                    <p>Lihat proses pengajuan dan respon dari petugas secara real time.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 fade-card" style="animation-delay:.3s">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="fa-solid fa-file-lines text-success"></i> Riwayat Gadai</h5>
                    <p>Akses seluruh data pengajuan sebelumnya dengan mudah.</p>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Section Informasi Tambahan -->
<div class="container my-5">
    <h3 class="fw-bold text-center mb-4">Kenapa Memilih Aplikasi Ini?</h3>

    <div class="row g-4">

        @php
            $info = [
                ['icon' => 'fa-shield-halved', 'text' => 'Data aman tersimpan dan terlindungi.'],
                ['icon' => 'fa-bolt', 'text' => 'Proses cepat tanpa menunggu lama.'],
                ['icon' => 'fa-handshake', 'text' => 'Dikelola oleh petugas terpercaya.'],
                ['icon' => 'fa-mobile-screen', 'text' => 'Semua layanan tersedia langsung dari perangkatmu.']
            ];
        @endphp

        @foreach ($info as $i => $item)
        <div class="col-md-3 fade-card" style="animation-delay: {{ 0.1 * ($i + 4) }}s">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body text-center p-4">
                    <i class="fa-solid {{ $item['icon'] }} text-success fs-2 mb-3"></i>
                    <p>{{ $item['text'] }}</p>
                </div>
            </div>
        </div>
        @endforeach

    </div>
</div>

<!-- Footer -->
<footer class="footer-area mt-5">
    <div class="container">

        <div class="row">

            <div class="col-md-4 mb-4">
                <h5 class="mb-3 fw-bold">gadaiMotor.app</h5>
                <p>Aplikasi pengajuan gadai motor yang cepat, aman, dan mudah digunakan.</p>
            </div>

            <div class="col-md-4 mb-4">
                <h6 class="fw-bold mb-3">Navigasi</h6>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('user.ajukan_gadai.index') }}">Ajukan Gadai</a></li>
                    <li><a href="#">Kebijakan Privasi</a></li>
                </ul>
            </div>

            <div class="col-md-4 mb-4">
                <h6 class="fw-bold mb-3">Kontak</h6>
                <p>Email: support@gadaimotor.app</p>
                <p>Telp: 0812-3456-7890</p>
            </div>

        </div>


    </div>
</footer>

@endsection
