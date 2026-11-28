<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Pengelola — JUMIANG GIS')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/jumiang.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div class="admin-shell d-flex">
        {{-- Desktop Sidebar --}}
        <aside id="adminSidebar" class="admin-sidebar d-none d-lg-flex flex-column p-3">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none mb-4 px-2 pt-1">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-white text-teal flex-shrink-0" style="width: 38px; height: 38px;">
                    <i class="bi bi-compass-fill"></i>
                </span>
                <div class="overflow-hidden">
                    <div class="fw-bold lh-sm text-nowrap">JUMIANG GIS</div>
                    <small class="text-white-50 text-nowrap">{{ auth()->user()->isAdmin() ? 'Panel Admin' : 'Panel Pengelola' }}</small>
                </div>
            </a>

            @include('layouts.partials.admin-nav')

            <div class="mt-auto pt-3 border-top border-white border-opacity-25">
                <a href="{{ route('home') }}" class="nav-link" target="_blank">
                    <i class="bi bi-box-arrow-up-right"></i> <span>Lihat Web Publik</span>
                </a>
            </div>
        </aside>

        {{-- Mobile Offcanvas Sidebar --}}
        <div class="offcanvas offcanvas-start admin-sidebar" tabindex="-1" id="adminOffcanvas" aria-labelledby="adminOffcanvasLabel">
            <div class="offcanvas-header border-bottom border-white border-opacity-25">
                <h5 class="offcanvas-title fw-bold text-white" id="adminOffcanvasLabel">
                    <i class="bi bi-compass-fill me-2"></i>JUMIANG GIS
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column">
                @include('layouts.partials.admin-nav')
                <div class="mt-auto pt-3 border-top border-white border-opacity-25">
                    <a href="{{ route('home') }}" class="nav-link" target="_blank">
                        <i class="bi bi-box-arrow-up-right"></i> <span>Lihat Web Publik</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Main Content Area --}}
        <div class="flex-grow-1 d-flex flex-column min-w-0">
            <header class="bg-white border-bottom px-3 px-lg-4 py-2 d-flex align-items-center justify-content-between sticky-top shadow-sm" style="z-index: 1020;">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-teal btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminOffcanvas" aria-label="Menu Mobile">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <button id="sidebarToggle" class="btn btn-outline-secondary btn-sm d-none d-lg-inline-flex align-items-center" type="button" title="Buka/Tutup Sidebar">
                        <i class="bi bi-layout-sidebar-inset"></i>
                    </button>
                    <div class="ms-1">
                        <h5 class="mb-0 fw-bold text-dark fs-6 fs-md-5">@yield('page_title', 'Dashboard')</h5>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 gap-md-3">
                    {{-- Notifikasi Dropdown --}}
                    <div class="dropdown">
                        <button class="btn btn-light btn-sm position-relative rounded-circle border" type="button" id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi" style="width: 36px; height: 36px;">
                            <i class="bi bi-bell"></i>
                            @if (($adminNotifications ?? collect())->isNotEmpty())
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                                    {{ $adminNotifications->count() }}
                                </span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end shadow border-0 p-0" aria-labelledby="notifDropdown" style="width: 300px;">
                            <div class="px-3 py-2 border-bottom bg-light fw-semibold small d-flex justify-content-between align-items-center">
                                <span>Notifikasi Sistem</span>
                                <span class="badge bg-teal rounded-pill">{{ ($adminNotifications ?? collect())->count() }}</span>
                            </div>
                            <div class="list-group list-group-flush small">
                                @forelse ($adminNotifications ?? collect() as $notif)
                                    <a href="{{ $notif['url'] }}" class="list-group-item list-group-item-action py-2">
                                        <div class="d-flex align-items-start gap-2">
                                            <i class="bi {{ $notif['icon'] }} mt-1"></i>
                                            <div>
                                                <div class="fw-semibold text-dark">{{ str($notif['title'])->limit(34) }}</div>
                                                <div class="text-muted">{{ $notif['subtitle'] }}</div>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <div class="p-3 text-center text-muted">Tidak ada notifikasi terbaru.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- Profil Pengguna Dropdown --}}
                    <div class="dropdown">
                        <button class="btn btn-light btn-sm dropdown-toggle d-flex align-items-center gap-2 rounded-pill border px-2 px-md-3" type="button" id="userProfileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-teal text-white fw-bold" style="width: 26px; height: 26px; font-size: 0.75rem;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="d-none d-md-inline small fw-semibold">{{ str(auth()->user()->name)->limit(20) }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 small" aria-labelledby="userProfileDropdown">
                            <li class="px-3 py-2 border-bottom">
                                <div class="fw-semibold">{{ auth()->user()->name }}</div>
                                <span class="badge {{ auth()->user()->isAdmin() ? 'bg-teal' : 'bg-primary' }} rounded-pill mt-1">
                                    {{ auth()->user()->roleLabel() }}
                                </span>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('admin.profile.edit') }}">
                                    <i class="bi bi-person-circle me-2 text-teal"></i>Profil Saya
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('peta') }}" target="_blank">
                                    <i class="bi bi-map me-2 text-ocean"></i>Lihat Peta Publik
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form action="{{ route('admin.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>

                    <form action="{{ route('admin.logout') }}" method="POST" class="d-none d-sm-block">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                            <i class="bi bi-power me-1"></i> Logout
                        </button>
                    </form>
                </div>
            </header>

            <main class="p-3 p-lg-4 flex-grow-1">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-octagon-fill me-2"></i>Periksa kembali input Anda:</div>
                        <ul class="mb-0 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="admin-footer px-3 px-lg-4 py-3 small text-muted d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <span>&copy; {{ date('Y') }} <strong>JUMIANG GIS</strong> — Sistem Informasi Geografis Wisata Bahari Pantai Jumiang</span>
                <span>PostgreSQL + PostGIS (SRID 4326)</span>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('adminSidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        if (sidebar && toggleBtn) {
            if (localStorage.getItem('jumiang_sidebar_collapsed') === '1') {
                sidebar.classList.add('collapsed');
            }
            toggleBtn.addEventListener('click', function () {
                sidebar.classList.toggle('collapsed');
                localStorage.setItem('jumiang_sidebar_collapsed', sidebar.classList.contains('collapsed') ? '1' : '0');
                setTimeout(() => window.dispatchEvent(new Event('resize')), 240);
            });
        }
    });
    </script>
    @stack('scripts')
</body>
</html>
