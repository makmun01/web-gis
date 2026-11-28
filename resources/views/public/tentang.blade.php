@extends('layouts.public')

@section('title', 'Tentang JUMIANG GIS')

@section('content')
<div class="container py-4 py-lg-5">
    <div class="row g-4 align-items-center mb-5">
        <div class="col-lg-7">
            <span class="badge bg-teal rounded-pill px-3 py-2 mb-3">Tentang Sistem</span>
            <h1 class="display-6 fw-bold mb-3">
                Perancangan dan Pengembangan Sistem Informasi Geografis Berbasis Web untuk Pemetaan Potensi Wisata Bahari Pantai Jumiang Kabupaten Pamekasan
            </h1>
            <p class="text-muted lh-lg">
                <strong>JUMIANG GIS (Jumiang Geographic Information System)</strong> adalah platform WebGIS yang mengintegrasikan data spasial dan informasi pariwisata Pantai Jumiang, Desa Tanjung, Kecamatan Pademawu, Kabupaten Pamekasan, Jawa Timur.
            </p>
            <p class="text-muted lh-lg mb-0">
                Aplikasi ini menyajikan peta interaktif berbasis OpenStreetMap, direktori destinasi, kondisi fasilitas umum, UMKM &amp; kuliner lokal, serta berita wisata yang dikelola secara terpusat oleh Admin dan Pengelola Wisata.
            </p>
        </div>
        <div class="col-lg-5">
            <div class="card card-coastal p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-bullseye text-teal me-2"></i>Tujuan Pengembangan Sistem</h5>
                <ul class="list-unstyled d-grid gap-2 small mb-0">
                    <li><i class="bi bi-check-circle-fill text-teal me-2"></i>Memetakan objek wisata bahari Pantai Jumiang.</li>
                    <li><i class="bi bi-check-circle-fill text-teal me-2"></i>Memetakan fasilitas umum kawasan wisata.</li>
                    <li><i class="bi bi-check-circle-fill text-teal me-2"></i>Memetakan lokasi UMKM dan sentra kuliner.</li>
                    <li><i class="bi bi-check-circle-fill text-teal me-2"></i>Menyediakan informasi geografis yang mudah diakses wisatawan.</li>
                    <li><i class="bi bi-check-circle-fill text-teal me-2"></i>Mempermudah pengelola memperbarui data spasial kawasan.</li>
                    <li><i class="bi bi-check-circle-fill text-teal me-2"></i>Mendukung pengembangan ekonomi masyarakat pesisir sekitar.</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Manfaat Sistem --}}
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card card-coastal p-4 h-100">
                <div class="stat-icon bg-teal bg-opacity-10 text-teal mb-3"><i class="bi bi-person-walking"></i></div>
                <h5 class="fw-bold">Manfaat bagi Wisatawan</h5>
                <p class="small text-muted mb-0">
                    Memudahkan wisatawan menemukan lokasi spot wisata, fasilitas ibadah, toilet, area parkir, serta kuliner lokal lengkap dengan rute menuju lokasi melalui peta interaktif tanpa perlu login.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-coastal p-4 h-100">
                <div class="stat-icon bg-primary bg-opacity-10 text-ocean mb-3"><i class="bi bi-shield-check"></i></div>
                <h5 class="fw-bold">Manfaat bagi Pengelola</h5>
                <p class="small text-muted mb-0">
                    Menyediakan dashboard statistik terpusat, pemantauan kondisi fasilitas, pengelolaan titik koordinat berbasis PostGIS, serta publikasi berita wisata yang terstruktur sesuai hak akses.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-coastal p-4 h-100">
                <div class="stat-icon bg-success bg-opacity-10 text-success mb-3"><i class="bi bi-shop"></i></div>
                <h5 class="fw-bold">Manfaat bagi Pelaku UMKM</h5>
                <p class="small text-muted mb-0">
                    Memperkenalkan produk kuliner, oleh-oleh, dan kerajinan lokal langsung pada peta wisata sehingga lebih mudah ditemukan dan dikunjungi oleh wisatawan.
                </p>
            </div>
        </div>
    </div>

    {{-- Teknologi yang Digunakan --}}
    <div class="card card-coastal p-4 mb-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-cpu text-teal me-2"></i>Teknologi yang Digunakan</h5>
        <div class="row g-3 small">
            <div class="col-sm-6 col-lg-3"><strong>Backend Framework:</strong> Laravel 12 (PHP 8.3+)</div>
            <div class="col-sm-6 col-lg-3"><strong>Database Spasial:</strong> PostgreSQL 16 + PostGIS (SRID 4326)</div>
            <div class="col-sm-6 col-lg-3"><strong>Peta Interaktif:</strong> Leaflet.js, MarkerCluster &amp; OpenStreetMap</div>
            <div class="col-sm-6 col-lg-3"><strong>Antarmuka &amp; Grafik:</strong> Blade, Bootstrap 5 &amp; Chart.js</div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="stat-tile text-center">
                <div class="fs-2 fw-bold text-teal">{{ $stats['lokasi'] }}</div>
                <div class="small text-muted">Titik Lokasi</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-tile text-center">
                <div class="fs-2 fw-bold text-ocean">{{ $stats['fasilitas'] }}</div>
                <div class="small text-muted">Fasilitas Tercatat</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-tile text-center">
                <div class="fs-2 fw-bold text-success">{{ $stats['umkm'] }}</div>
                <div class="small text-muted">UMKM Terdaftar</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-tile text-center">
                <div class="fs-2 fw-bold text-warning">{{ $stats['berita'] }}</div>
                <div class="small text-muted">Artikel Wisata</div>
            </div>
        </div>
    </div>

    <div class="alert alert-info border-0 shadow-sm">
        <h6 class="fw-bold mb-1"><i class="bi bi-info-circle-fill me-2"></i>Keterangan Data Demonstrasi</h6>
        <p class="small mb-0">
            Seluruh titik koordinat dan konten awal yang diberi label <strong>[DEMO]</strong> digunakan sebagai data simulasi pengujian aplikasi WebGIS dan tidak diklaim sebagai hasil pengukuran survei lapangan resmi.
        </p>
    </div>
</div>
@endsection
