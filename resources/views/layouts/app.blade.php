<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tonni Homstey - Kenyamanan Menginap Terbaik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        html { scroll-behavior: smooth; }
        section { scroll-margin-top: 85px; }
        .hero-section {
            background: linear-gradient(rgba(13, 27, 42, 0.75), rgba(13, 27, 42, 0.75)),
                        url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1600&auto=format&fit=crop&q=80') center/cover no-repeat;
            min-height: 480px;
            display: flex;
            align-items: center;
        }
        .card-hover {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.12) !important;
        }
        .feature-icon {
            width: 56px;
            height: 56px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 1.5rem;
        }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm py-2">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}#beranda">
            <img src="{{ asset('images/logo_homestay.png') }}" alt="Logo Tonni Homstey" style="height: 48px; width: auto; object-fit: contain;">
            <span>Tonni Homstey</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse show" id="mainNav">
            <ul class="navbar-nav me-auto ms-lg-3">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#beranda">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#tentang">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#fasilitas">Fasilitas</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kamar">Pilih Kamar</a></li>
                @auth
                    @if(auth()->user()->role === 'tamu')
                        <li class="nav-item"><a class="nav-link text-warning fw-semibold" href="{{ route('reservations.my') }}">Reservasi Saya</a></li>
                    @endif
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item"><a class="nav-link text-warning fw-semibold" href="{{ route('rooms.index') }}">Data Kamar</a></li>
                    @endif
                    @if(in_array(auth()->user()->role, ['admin', 'resepsionis']))
                        <li class="nav-item"><a class="nav-link text-info fw-semibold" href="{{ route('reservations.index') }}">Check-In / Out</a></li>
                        <li class="nav-item"><a class="nav-link text-info fw-semibold" href="{{ route('laporan.okupansi') }}">Laporan Okupansi</a></li>
                    @endif
                @endauth
            </ul>
            <ul class="navbar-nav align-items-lg-center gap-2">
                @guest
                    <li class="nav-item"><a class="btn btn-outline-light btn-sm px-3" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="btn btn-primary btn-sm px-3" href="{{ route('register') }}">Daftar Tamu</a></li>
                @else
                    <li class="nav-item">
                        <span class="nav-link text-white small">
                            <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                            <span class="badge bg-primary ms-1">{{ ucfirst(auth()->user()->role) }}</span>
                        </span>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button class="btn btn-sm btn-danger">Logout</button>
                        </form>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

@if(session('success') || $errors->any())
<div class="container mt-3">
    @if(session('success'))
        <div class="alert alert-success shadow-sm mb-0">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger shadow-sm mb-0">
            <ul class="mb-0">@foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach</ul>
        </div>
    @endif
</div>
@endif

@yield('hero')

<main class="container my-4 flex-grow-1">
    @yield('content')
</main>

<footer id="kontak" class="bg-dark text-light pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="{{ asset('images/logo_homestay.png') }}" alt="Logo Tonni Homstey" style="height: 45px; width: auto;">
                    <h5 class="fw-bold mb-0 text-white">Tonni Homstey</h5>
                </div>
                <p class="text-secondary small">
                    Penginapan modern dengan suasana hangat serasa di rumah sendiri. Melayani kebutuhan istirahat keluarga, perjalanan bisnis, maupun liburan akhir pekan Anda dengan standar kebersihan dan pelayanan terbaik.
                </p>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold text-white mb-3">Jam Operasional</h6>
                <ul class="list-unstyled text-secondary small">
                    <li class="mb-2"><i class="bi bi-clock me-2 text-primary"></i>Check-In: 14.00 WIB</li>
                    <li class="mb-2"><i class="bi bi-clock-history me-2 text-primary"></i>Check-Out: 12.00 WIB</li>
                    <li><i class="bi bi-headset me-2 text-primary"></i>Resepsionis: 24 Jam</li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold text-white mb-3">Hubungi Kami</h6>
                <ul class="list-unstyled text-secondary small">
                    <li class="mb-2"><i class="bi bi-geo-alt-fill me-2 text-danger"></i>Jl. Raya Utama No. 88, Tangerang, Banten</li>
                    <li class="mb-2"><i class="bi bi-whatsapp me-2 text-success"></i>+62 812-3456-7890</li>
                    <li><i class="bi bi-envelope-fill me-2 text-info"></i>reservasi@tonnihomstey.com</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <div class="text-center text-secondary small">
            &copy; {{ date('Y') }} <strong>Tonni Homstey</strong>. All Rights Reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>