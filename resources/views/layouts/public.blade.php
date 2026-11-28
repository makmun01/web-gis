<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'JUMIANG GIS — Sistem Informasi Geografis Wisata Bahari Pantai Jumiang')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/jumiang.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-xl navbar-jumiang sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-teal" href="{{ route('home') }}">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-teal text-white" style="width: 38px; height: 38px;">
                    <i class="bi bi-compass-fill"></i>
                </span>
                <span>
                    JUMIANG <span class="text-ocean">GIS</span>
                </span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar" aria-controls="publicNavbar" aria-expanded="false" aria-label="Toggle navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="publicNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-xl-0 gap-xl-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('profil') ? 'active' : '' }}" href="{{ route('profil') }}">Profil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('peta') ? 'active' : '' }}" href="{{ route('peta') }}">Peta GIS</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('destinasi.*', 'lokasi.*') ? 'active' : '' }}" href="{{ route('destinasi.index') }}">Destinasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('fasilitas.*') ? 'active' : '' }}" href="{{ route('fasilitas.index') }}">Fasilitas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('umkm.*') ? 'active' : '' }}" href="{{ route('umkm.index') }}">UMKM</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('berita.*') ? 'active' : '' }}" href="{{ route('berita.index') }}">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('peta') }}" class="btn btn-teal btn-sm px-3 rounded-pill">
                        <i class="bi bi-map me-1"></i> Jelajahi Peta
                    </a>
                    @auth
                        @if (auth()->user()->hasRole('admin', 'pengelola'))
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-teal btn-sm px-3 rounded-pill">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                        @else
                            <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary btn-sm px-3 rounded-pill">Logout</button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('admin.login') }}" class="btn btn-outline-secondary btn-sm px-3 rounded-pill">
                            <i class="bi bi-person-lock me-1"></i> Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    @php
        $footerProfil = \Illuminate\Support\Facades\Schema::hasTable('profil_wisata')
            ? \App\Models\ProfilWisata::first()
            : null;
    @endphp
    <footer class="footer-jumiang mt-5 pt-5 pb-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-teal text-white" style="width: 36px; height: 36px;">
                            <i class="bi bi-compass-fill"></i>
                        </span>
                        <h5 class="mb-0 fw-bold text-white">JUMIANG GIS</h5>
                    </div>
                    <p class="text-white-50 small mb-3">
                        Sistem Informasi Geografis Berbasis Web untuk Pemetaan Potensi Wisata Bahari Pantai Jumiang, Desa Tanjung, Kecamatan Pademawu, Kabupaten Pamekasan, Jawa Timur.
                    </p>
                    <p class="small text-warning-emphasis bg-warning bg-opacity-10 border border-warning border-opacity-25 rounded-3 p-2 mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Data awal bertanda <strong>[DEMO]</strong> merupakan data contoh untuk pengujian aplikasi dan bukan hasil survei koordinat resmi.
                    </p>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="fw-semibold text-white mb-3">Menu Wisatawan</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="{{ route('profil') }}" class="text-white-50 text-decoration-none">Profil Pantai Jumiang</a></li>
                        <li><a href="{{ route('peta') }}" class="text-white-50 text-decoration-none">Peta Interaktif GIS</a></li>
                        <li><a href="{{ route('destinasi.index') }}" class="text-white-50 text-decoration-none">Destinasi Wisata</a></li>
                        <li><a href="{{ route('fasilitas.index') }}" class="text-white-50 text-decoration-none">Fasilitas Umum</a></li>
                        <li><a href="{{ route('umkm.index') }}" class="text-white-50 text-decoration-none">UMKM &amp; Kuliner</a></li>
                        <li><a href="{{ route('berita.index') }}" class="text-white-50 text-decoration-none">Berita Wisata</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-4">
                    <h6 class="fw-semibold text-white mb-3">Informasi &amp; Kontak Pengelola</h6>
                    <ul class="list-unstyled small text-white-50 d-grid gap-2">
                        <li><i class="bi bi-geo-alt me-2 text-info"></i>{{ $footerProfil?->alamat_sekretariat ?: 'Desa Tanjung, Kec. Pademawu, Kab. Pamekasan' }}</li>
                        @if ($footerProfil?->kontak_pengelola)
                            <li><i class="bi bi-telephone me-2 text-info"></i>{{ $footerProfil->kontak_pengelola }}</li>
                        @endif
                        @if ($footerProfil?->email_pengelola)
                            <li><i class="bi bi-envelope me-2 text-info"></i>{{ $footerProfil->email_pengelola }}</li>
                        @endif
                        <li><i class="bi bi-layers me-2 text-info"></i>OpenStreetMap &amp; PostgreSQL / PostGIS (SRID 4326)</li>
                        <li><i class="bi bi-shield-lock me-2 text-info"></i><a href="{{ route('admin.login') }}" class="text-white text-decoration-none">Portal Login Admin &amp; Pengelola</a></li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary border-opacity-25 my-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-white-50 gap-2">
                <span>&copy; {{ date('Y') }} JUMIANG GIS — Pemetaan Potensi Wisata Bahari Pantai Jumiang Pamekasan.</span>
                <span>Dibangun dengan Laravel 12, Bootstrap 5, Leaflet.js &amp; PostGIS</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
