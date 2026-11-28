@extends('layouts.public')

@section('title', 'JUMIANG GIS — Jelajahi Pesona Wisata Pantai Jumiang')

@section('content')
<div class="container py-4 py-lg-5">
    {{-- Hero Section --}}
    <section class="hero-jumiang p-4 p-lg-5 mb-5 shadow-sm">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-white text-teal rounded-pill px-3 py-2 mb-3 fw-semibold">
                    <i class="bi bi-geo-alt-fill me-1"></i> Desa Tanjung, Kec. Pademawu, Kab. Pamekasan
                </span>
                <h1 class="display-5 fw-bold mb-3">
                    Jelajahi Pesona Wisata Pantai Jumiang
                </h1>
                <p class="lead mb-4" style="opacity: 0.94;">
                    Portal resmi informasi pariwisata dan Sistem Informasi Geografis (JUMIANG GIS) untuk memetakan destinasi bahari, fasilitas umum, kuliner pesisir, serta UMKM lokal Pantai Jumiang.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('peta') }}" class="btn btn-light btn-lg text-teal fw-semibold rounded-pill px-4">
                        <i class="bi bi-map-fill me-2"></i>Jelajahi Peta
                    </a>
                    <a href="{{ route('destinasi.index') }}" class="btn btn-outline-light btn-lg rounded-pill px-4">
                        <i class="bi bi-compass me-2"></i>Lihat Destinasi
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="bg-white bg-opacity-10 border border-white border-opacity-25 rounded-4 p-2">
                    <img src="{{ $profil ? $profil->fotoUrl() : asset('images/hero-jumiang.svg') }}" alt="Ilustrasi Kawasan Wisata Pantai Jumiang Pamekasan" class="img-fluid rounded-3 w-100" style="max-height: 310px; object-fit: cover;">
                    <div class="small text-white-50 text-center mt-2">
                        <i class="bi bi-image me-1"></i> Visual ilustrasi kawasan Pantai Jumiang (dapat diperbarui Admin melalui menu Profil Wisata)
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Ringkasan Statistik Database --}}
    <section class="mb-5">
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="stat-tile h-100 d-flex align-items-center gap-3">
                    <div class="stat-icon bg-teal bg-opacity-10 text-teal">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold lh-1">{{ $stats['lokasi'] }}</div>
                        <small class="text-muted">Lokasi Terpetakan</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-tile h-100 d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary bg-opacity-10 text-ocean">
                        <i class="bi bi-building-check"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold lh-1">{{ $stats['fasilitas'] }}</div>
                        <small class="text-muted">Fasilitas Umum</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-tile h-100 d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-shop"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold lh-1">{{ $stats['umkm'] }}</div>
                        <small class="text-muted">UMKM &amp; Kuliner</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-tile h-100 d-flex align-items-center gap-3">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-tags-fill"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold lh-1">{{ $stats['kategori'] }}</div>
                        <small class="text-muted">Kategori Spasial</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Rekomendasi Lokasi Wisata --}}
    <section class="mb-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
            <div>
                <span class="text-teal fw-semibold small text-uppercase">Destinasi Pilihan</span>
                <h2 class="fw-bold mb-0">Rekomendasi Lokasi Wisata</h2>
            </div>
            <a href="{{ route('destinasi.index') }}" class="btn btn-outline-teal btn-sm rounded-pill px-3">
                Lihat Semua Destinasi <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse ($lokasiUnggulan as $lokasi)
                <div class="col-md-6 col-lg-4">
                    <div class="card card-coastal h-100 overflow-hidden">
                        <img src="{{ $lokasi->fotoUrl() }}" class="card-img-cover" alt="{{ $lokasi->nama_lokasi }}">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge rounded-pill" style="background-color: {{ $lokasi->kategori?->warna ?? '#0f766e' }}">
                                    <i class="bi {{ $lokasi->kategori?->ikon ?? 'bi-geo-alt' }} me-1"></i>
                                    {{ $lokasi->kategori?->nama_kategori ?? 'Umum' }}
                                </span>
                                @if ($lokasi->is_unggulan)
                                    <span class="badge bg-warning text-dark rounded-pill">
                                        <i class="bi bi-star-fill me-1"></i>Unggulan
                                    </span>
                                @endif
                            </div>
                            <h5 class="card-title fw-bold">{{ $lokasi->nama_lokasi }}</h5>
                            <p class="card-text text-muted small flex-grow-1">{{ str($lokasi->deskripsi)->limit(115) }}</p>
                            <div class="small text-muted mb-3">
                                <i class="bi bi-pin-map me-1 text-teal"></i>{{ str($lokasi->alamat)->limit(55) }}
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('destinasi.show', $lokasi->id) }}" class="btn btn-teal btn-sm flex-grow-1 rounded-pill">
                                    Detail Destinasi
                                </a>
                                <a href="{{ route('peta', ['fokus' => $lokasi->id]) }}" class="btn btn-outline-teal btn-sm rounded-pill" title="Lihat di Peta">
                                    <i class="bi bi-map"></i>
                                </a>
                                <a href="{{ $lokasi->googleMapsUrl() }}" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm rounded-pill" title="Google Maps">
                                    <i class="bi bi-sign-turn-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center">Belum ada data lokasi wisata yang dipublikasikan.</div>
                </div>
            @endforelse
        </div>
    </section>

    {{-- Daftar Fasilitas Unggulan --}}
    <section class="mb-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
            <div>
                <span class="text-ocean fw-semibold small text-uppercase">Kenyamanan Wisatawan</span>
                <h2 class="fw-bold mb-0">Fasilitas Kawasan Wisata</h2>
            </div>
            <a href="{{ route('fasilitas.index') }}" class="btn btn-outline-teal btn-sm rounded-pill px-3">
                Semua Fasilitas <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse ($fasilitasUnggulan as $fas)
                <div class="col-md-6 col-lg-3">
                    <div class="card card-coastal h-100 overflow-hidden">
                        <img src="{{ $fas->fotoUrl() }}" class="card-img-cover" style="height: 155px;" alt="{{ $fas->nama_fasilitas }}">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2 gap-1">
                                <span class="badge bg-light text-dark border">{{ $fas->jenis_fasilitas }}</span>
                                <span class="badge {{ $fas->kondisiBadgeClass() }} rounded-pill">{{ $fas->kondisiLabel() }}</span>
                            </div>
                            <h6 class="fw-bold mb-1">{{ $fas->nama_fasilitas }}</h6>
                            <p class="small text-muted mb-2 flex-grow-1">{{ str($fas->deskripsi)->limit(80) }}</p>
                            @if ($fas->lokasi)
                                <a href="{{ route('peta', ['fokus' => $fas->lokasi->id]) }}" class="small text-teal text-decoration-none fw-semibold">
                                    <i class="bi bi-map me-1"></i>Lihat di Peta
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center">Belum ada data fasilitas yang dipublikasikan.</div>
                </div>
            @endforelse
        </div>
    </section>

    {{-- Rekomendasi UMKM --}}
    <section class="mb-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
            <div>
                <span class="text-success fw-semibold small text-uppercase">Ekonomi Pesisir</span>
                <h2 class="fw-bold mb-0">Rekomendasi UMKM &amp; Kuliner</h2>
            </div>
            <a href="{{ route('umkm.index') }}" class="btn btn-outline-teal btn-sm rounded-pill px-3">
                Jelajah UMKM <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse ($umkmRekomendasi as $umkm)
                <div class="col-md-6 col-lg-3">
                    <div class="card card-coastal h-100 overflow-hidden">
                        <img src="{{ $umkm->fotoUrl() }}" class="card-img-cover" style="height: 170px;" alt="{{ $umkm->nama_usaha }}">
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-success bg-opacity-10 text-success align-self-start mb-2 rounded-pill">
                                {{ $umkm->jenis_usaha }}
                            </span>
                            <h6 class="fw-bold mb-1">{{ $umkm->nama_usaha }}</h6>
                            <p class="small text-muted mb-2 flex-grow-1">{{ str($umkm->deskripsi)->limit(85) }}</p>
                            @if ($umkm->nama_pemilik)
                                <div class="small text-muted">
                                    <i class="bi bi-person me-1"></i>{{ $umkm->nama_pemilik }}
                                </div>
                            @endif
                            @if ($umkm->lokasi)
                                <a href="{{ route('peta', ['fokus' => $umkm->lokasi->id]) }}" class="small text-teal text-decoration-none mt-2 fw-semibold">
                                    <i class="bi bi-geo-alt me-1"></i>Lihat Lokasi di Peta
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center">Belum ada data rekomendasi UMKM.</div>
                </div>
            @endforelse
        </div>
    </section>

    {{-- Berita Terbaru --}}
    <section>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
            <div>
                <span class="text-teal fw-semibold small text-uppercase">Informasi Kawasan</span>
                <h2 class="fw-bold mb-0">Berita &amp; Pengumuman Terbaru</h2>
            </div>
            <a href="{{ route('berita.index') }}" class="btn btn-outline-teal btn-sm rounded-pill px-3">
                Semua Berita <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse ($beritaTerbaru as $berita)
                <div class="col-md-4">
                    <div class="card card-coastal h-100 overflow-hidden">
                        <img src="{{ $berita->gambarUrl() }}" class="card-img-cover" style="height: 185px;" alt="{{ $berita->judul }}">
                        <div class="card-body d-flex flex-column">
                            <div class="small text-muted mb-2">
                                <i class="bi bi-calendar3 me-1"></i>{{ $berita->tanggal_publikasi?->translatedFormat('d M Y') }}
                            </div>
                            <h5 class="fw-bold fs-6">{{ $berita->judul }}</h5>
                            <p class="small text-muted flex-grow-1">{{ str(strip_tags($berita->isi))->limit(110) }}</p>
                            <a href="{{ route('berita.show', $berita->id) }}" class="btn btn-outline-teal btn-sm rounded-pill align-self-start">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center">Belum ada berita terbaru.</div>
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection
