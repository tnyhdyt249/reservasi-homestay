@extends('layouts.app')

@section('hero')
<section id="beranda" class="hero-section text-white">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-primary px-3 py-2 mb-3 text-uppercase fw-semibold">Hotel &amp; Homestay Pilihan</span>
                <h1 class="display-4 fw-bold mb-3">Selamat Datang di Tonni Homstey</h1>
                <p class="lead text-light opacity-75 mb-4">
                    Nikmati pengalaman menginap yang tenang, bersih, dan strategis dengan fasilitas lengkap serta pelayanan ramah 24 jam untuk perjalanan bisnis maupun liburan keluarga Anda.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#booking-box" class="btn btn-primary btn-lg px-4 fw-semibold">
                        <i class="bi bi-calendar-check me-2"></i>Cek Ketersediaan
                    </a>
                    <a href="#tentang" class="btn btn-outline-light btn-lg px-4">
                        Tentang Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')
<!-- Kotak Pencarian Tanggal Check-In & Check-Out -->
<div id="booking-box" class="card shadow border-0 mb-5" style="margin-top: -55px; position: relative; z-index: 10;">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-search text-primary me-2"></i>Cari &amp; Pesan Kamar Sekarang</h5>
        <form action="{{ route('home') }}#kamar" method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold small text-muted">TANGGAL CHECK-IN</label>
                <input type="date" name="check_in" value="{{ $checkIn }}" min="{{ date('Y-m-d') }}" class="form-control form-control-lg" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small text-muted">TANGGAL CHECK-OUT</label>
                <input type="date" name="check_out" value="{{ $checkOut }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="form-control form-control-lg" required>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold">
                    <i class="bi bi-check2-circle me-1"></i> Cari Kamar Tersedia
                </button>
            </div>
        </form>
    </div>
</div>

<!-- SECTION 1: TENTANG KAMI -->
<section id="tentang" class="py-4 mb-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-6">
            <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=900&auto=format&fit=crop&q=80" alt="Suasana Tonni Homstey" class="img-fluid rounded-4 shadow">
        </div>
        <div class="col-lg-6">
            <span class="text-primary fw-bold text-uppercase small">Tentang Kami</span>
            <h2 class="fw-bold mt-1 mb-3">Kenyamanan Modern dengan Kehangatan Rumah Sendiri</h2>
            <p class="text-muted">
                <strong>Tonni Homstey</strong> hadir sebagai akomodasi pilihan utama yang memadukan desain kamar modern, kebersihan terjaga, dan akses mudah ke berbagai pusat aktivitas di Tangerang dan sekitarnya. Setiap kamar ditata dengan standar kenyamanan tinggi agar tamu dapat beristirahat secara maksimal.
            </p>
            <ul class="list-unstyled text-muted mb-4">
                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Proses check-in cepat dan reservasi online transparan tanpa biaya tersembunyi.</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Pilihan kamar fleksibel mulai dari Standard, Deluxe, hingga Suite keluarga.</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Kebersihan sprei, handuk, dan sanitasi ruangan selalu disterilkan sebelum tamu tiba.</li>
            </ul>
            <div class="row text-center g-3">
                <div class="col-4">
                    <div class="p-3 bg-white rounded-3 shadow-sm">
                        <h4 class="fw-bold text-primary mb-0">24 Jam</h4>
                        <small class="text-muted">Layanan Staf</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-3 bg-white rounded-3 shadow-sm">
                        <h4 class="fw-bold text-success mb-0">100%</h4>
                        <small class="text-muted">Kamar Steril</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-3 bg-white rounded-3 shadow-sm">
                        <h4 class="fw-bold text-warning mb-0">4.9/5</h4>
                        <small class="text-muted">Kepuasan Tamu</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 2: FASILITAS -->
<section id="fasilitas" class="py-4 mb-5">
    <div class="text-center mb-4">
        <span class="text-primary fw-bold text-uppercase small">Fasilitas &amp; Layanan</span>
        <h2 class="fw-bold mt-1">Fasilitas Lengkap untuk Kenyamanan Anda</h2>
        <p class="text-muted mx-auto" style="max-width: 620px;">Kami menyediakan berbagai fasilitas penunjang agar aktivitas kerja maupun waktu istirahat Anda berjalan lancar.</p>
    </div>
    <div class="row g-3">
        <div class="col-md-3 col-6">
            <div class="card card-hover border-0 shadow-sm h-100 text-center p-3">
                <div class="card-body">
                    <div class="feature-icon bg-primary bg-opacity-10 text-primary mb-3"><i class="bi bi-wifi"></i></div>
                    <h6 class="fw-bold">Free WiFi Cepat</h6>
                    <p class="text-muted small mb-0">Akses internet berkecepatan tinggi di seluruh kamar dan area lobi.</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card card-hover border-0 shadow-sm h-100 text-center p-3">
                <div class="card-body">
                    <div class="feature-icon bg-success bg-opacity-10 text-success mb-3"><i class="bi bi-snow"></i></div>
                    <h6 class="fw-bold">Full AC &amp; Water Heater</h6>
                    <p class="text-muted small mb-0">Pendingin ruangan sejuk dan kamar mandi dalam dengan air hangat.</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card card-hover border-0 shadow-sm h-100 text-center p-3">
                <div class="card-body">
                    <div class="feature-icon bg-warning bg-opacity-10 text-warning mb-3"><i class="bi bi-car-front-fill"></i></div>
                    <h6 class="fw-bold">Area Parkir Luas</h6>
                    <p class="text-muted small mb-0">Parkir gratis dan aman untuk kendaraan roda dua maupun mobil.</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card card-hover border-0 shadow-sm h-100 text-center p-3">
                <div class="card-body">
                    <div class="feature-icon bg-danger bg-opacity-10 text-danger mb-3"><i class="bi bi-shield-check"></i></div>
                    <h6 class="fw-bold">Keamanan 24 Jam</h6>
                    <p class="text-muted small mb-0">Pengawasan CCTV aktif dan petugas resepsionis siap siaga 24 jam.</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card card-hover border-0 shadow-sm h-100 text-center p-3">
                <div class="card-body">
                    <div class="feature-icon bg-info bg-opacity-10 text-info mb-3"><i class="bi bi-cup-hot-fill"></i></div>
                    <h6 class="fw-bold">Sarapan &amp; Kopi/Teh</h6>
                    <p class="text-muted small mb-0">Tersedia layanan sarapan pagi dan minuman hangat di ruang makan.</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card card-hover border-0 shadow-sm h-100 text-center p-3">
                <div class="card-body">
                    <div class="feature-icon bg-secondary bg-opacity-10 text-secondary mb-3"><i class="bi bi-tv"></i></div>
                    <h6 class="fw-bold">Smart TV Hiburan</h6>
                    <p class="text-muted small mb-0">Dilengkapi saluran digital dan akses hiburan di dalam kamar.</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card card-hover border-0 shadow-sm h-100 text-center p-3">
                <div class="card-body">
                    <div class="feature-icon bg-primary bg-opacity-10 text-primary mb-3"><i class="bi bi-stars"></i></div>
                    <h6 class="fw-bold">Housekeeping Harian</h6>
                    <p class="text-muted small mb-0">Pembersihan kamar rutin serta penggantian handuk dan perlengkapan mandi.</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card card-hover border-0 shadow-sm h-100 text-center p-3">
                <div class="card-body">
                    <div class="feature-icon bg-success bg-opacity-10 text-success mb-3"><i class="bi bi-geo-alt"></i></div>
                    <h6 class="fw-bold">Lokasi Strategis</h6>
                    <p class="text-muted small mb-0">Dekat dengan pusat kuliner, minimarket, dan akses transportasi umum.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 3: PILIH KAMAR -->
<section id="kamar" class="pt-2">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
        <div>
            <span class="text-primary fw-bold text-uppercase small">Akomodasi Kami</span>
            <h2 class="fw-bold mt-1 mb-0">
                @if($checkIn && $checkOut)
                    Kamar Tersedia ({{ $checkIn }} s/d {{ $checkOut }})
                @else
                    Pilih Kamar Sesuai Kebutuhan Anda
                @endif
            </h2>
        </div>
        @if($checkIn && $checkOut)
            <a href="{{ route('home') }}#kamar" class="btn btn-sm btn-outline-secondary">Tampilkan Semua Kamar</a>
        @endif
    </div>

    @php
        $defaultFotos = [
            'Standard' => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=600&auto=format&fit=crop&q=80',
            'Deluxe'   => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=600&auto=format&fit=crop&q=80',
            'Suite'    => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=600&auto=format&fit=crop&q=80',
        ];
    @endphp

    <div class="row g-4">
        @forelse($availableRooms as $room)
            @php
                $fotoUrl = $room->foto
                    ? (str_starts_with($room->foto, 'http') ? $room->foto : asset('storage/' . $room->foto))
                    : ($defaultFotos[$room->tipe_kamar] ?? $defaultFotos['Standard']);
            @endphp
            <div class="col-md-4">
                <div class="card card-hover border-0 h-100 shadow-sm overflow-hidden rounded-4">
                    <div class="position-relative">
                        <img src="{{ $fotoUrl }}" class="card-img-top" alt="Foto {{ $room->tipe_kamar }}" style="height: 215px; object-fit: cover;">
                        <span class="badge bg-dark bg-opacity-75 position-absolute top-0 end-0 m-3 px-3 py-2">
                            {{ $room->tipe_kamar }}
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="fw-bold mb-0">Kamar {{ $room->nomor_kamar }}</h5>
                            <span class="text-muted small"><i class="bi bi-people-fill me-1"></i>{{ $room->kapasitas }} Orang</span>
                        </div>
                        <p class="fw-bold text-success fs-5 mb-2">
                            Rp {{ number_format($room->harga_per_malam, 0, ',', '.') }}
                            <span class="text-muted fw-normal fs-6">/ malam</span>
                        </p>
                        <p class="text-muted small mb-0">{{ $room->deskripsi }}</p>
                    </div>
                    <div class="card-footer bg-white border-top-0 px-4 pb-4 pt-0">
                        @auth
                            @if(auth()->user()->role === 'tamu')
                                @if($checkIn && $checkOut)
                                    <form action="{{ route('reservations.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="room_id" value="{{ $room->id }}">
                                        <input type="hidden" name="check_in_date" value="{{ $checkIn }}">
                                        <input type="hidden" name="check_out_date" value="{{ $checkOut }}">
                                        <button type="submit" class="btn btn-success w-100 fw-semibold py-2">
                                            <i class="bi bi-bag-check me-1"></i> Pesan Sekarang
                                        </button>
                                    </form>
                                @else
                                    <a href="#booking-box" class="btn btn-outline-primary w-100 small">
                                        Pilih Tanggal Check-In di Atas
                                    </a>
                                @endif
                            @else
                                <div class="text-center text-muted small py-2 bg-light rounded">
                                    Login sebagai Tamu untuk memesan
                                </div>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary w-100 fw-semibold py-2">
                                Login untuk Memesan
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">
                    Data kamar masih kosong. Jalankan <code>php artisan db:seed</code> di terminal atau tambahkan kamar lewat menu <strong>Data Kamar</strong> (Admin).
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection