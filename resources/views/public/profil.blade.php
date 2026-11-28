@extends('layouts.public')

@section('title', 'Profil Wisata Pantai Jumiang — JUMIANG GIS')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
@endpush

@section('content')
<div class="container py-4 py-lg-5">
    <div class="row g-4 align-items-center mb-5">
        <div class="col-lg-6">
            <span class="badge bg-teal rounded-pill px-3 py-2 mb-3">Profil Kawasan Wisata</span>
            <h1 class="display-6 fw-bold mb-3">{{ $profil?->judul ?? 'Profil Kawasan Wisata Bahari Pantai Jumiang' }}</h1>
            <p class="text-muted lead mb-3">
                {{ $profil?->subjudul ?? 'Desa Tanjung, Kecamatan Pademawu, Kabupaten Pamekasan, Jawa Timur' }}
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('peta') }}" class="btn btn-teal rounded-pill px-4">
                    <i class="bi bi-map me-1"></i> Jelajahi Peta GIS
                </a>
                <a href="{{ route('destinasi.index') }}" class="btn btn-outline-teal rounded-pill px-4">
                    <i class="bi bi-compass me-1"></i> Lihat Destinasi
                </a>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card card-coastal overflow-hidden p-2">
                <img src="{{ $profil ? $profil->fotoUrl() : asset('images/hero-jumiang.svg') }}" alt="Kawasan Wisata Pantai Jumiang" class="img-fluid rounded-3 w-100" style="max-height: 340px; object-fit: cover;">
            </div>
        </div>
    </div>

    {{-- Statistik Terverifikasi Database --}}
    <div class="row g-3 mb-5">
        <div class="col-6 col-md-3">
            <div class="stat-tile text-center">
                <div class="fs-2 fw-bold text-teal">{{ $stats['lokasi'] }}</div>
                <div class="small text-muted">Titik Lokasi Terpublikasi</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-tile text-center">
                <div class="fs-2 fw-bold text-ocean">{{ $stats['fasilitas'] }}</div>
                <div class="small text-muted">Fasilitas Tersedia</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-tile text-center">
                <div class="fs-2 fw-bold text-success">{{ $stats['umkm'] }}</div>
                <div class="small text-muted">UMKM Terdata</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-tile text-center">
                <div class="fs-2 fw-bold text-warning">{{ $stats['kategori'] }}</div>
                <div class="small text-muted">Kategori Spasial</div>
            </div>
        </div>
    </div>

    @if ($profil)
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="card card-coastal p-4 h-100">
                    <h4 class="fw-bold mb-3"><i class="bi bi-book text-teal me-2"></i>Sejarah Pantai Jumiang</h4>
                    <div class="small text-muted lh-lg" style="white-space: pre-line;">{{ $profil->sejarah }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-coastal p-4 h-100">
                    <h4 class="fw-bold mb-3"><i class="bi bi-compass text-ocean me-2"></i>Gambaran Umum Kawasan</h4>
                    <div class="small text-muted lh-lg" style="white-space: pre-line;">{{ $profil->gambaran_umum }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-coastal p-4 h-100">
                    <h4 class="fw-bold mb-3"><i class="bi bi-water text-teal me-2"></i>Daya Tarik Wisata</h4>
                    <div class="small text-muted lh-lg" style="white-space: pre-line;">{{ $profil->daya_tarik }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-coastal p-4 h-100">
                    <h4 class="fw-bold mb-3"><i class="bi bi-graph-up-arrow text-success me-2"></i>Potensi Ekonomi Masyarakat</h4>
                    <div class="small text-muted lh-lg" style="white-space: pre-line;">{{ $profil->potensi_ekonomi }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-coastal p-4 h-100">
                    <h4 class="fw-bold mb-3"><i class="bi bi-shop text-success me-2"></i>Potensi UMKM</h4>
                    <div class="small text-muted lh-lg" style="white-space: pre-line;">{{ $profil->potensi_umkm }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-coastal p-4 h-100">
                    <h4 class="fw-bold mb-3"><i class="bi bi-geo-alt-fill text-ocean me-2"></i>Informasi Geografis</h4>
                    <div class="small text-muted lh-lg" style="white-space: pre-line;">{{ $profil->informasi_geografis }}</div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info border-0 shadow-sm mb-5">
            Konten profil wisata belum diisi. Administrator dapat melengkapi profil melalui menu <strong>Profil Wisata</strong> di panel admin.
        </div>
    @endif

    {{-- Mini Peta Persebaran --}}
    <div class="card card-coastal p-4">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-3 gap-2">
            <div>
                <h4 class="fw-bold mb-1"><i class="bi bi-map-fill text-teal me-2"></i>Peta Geografis Kawasan</h4>
                <p class="small text-muted mb-0">Menampilkan {{ $profilMapPoints->count() }} titik lokasi terpublikasi langsung dari database PostgreSQL/PostGIS.</p>
            </div>
            <a href="{{ route('peta') }}" class="btn btn-teal btn-sm rounded-pill px-4">Buka Peta Lengkap</a>
        </div>
        <div id="profilMiniMap" class="mini-map-wrapper" style="height: 360px;"></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const map = L.map('profilMiniMap').setView([-7.2297, 113.5384], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const esc = (str) => { const d = document.createElement('div'); d.textContent = str ?? ''; return d.innerHTML; };
    const points = @json($profilMapPoints);

    if (points.length > 0) {
        const bounds = [];
        points.forEach((p) => {
            bounds.push([p.lat, p.lng]);
            L.marker([p.lat, p.lng]).addTo(map)
                .bindPopup(`<strong>${esc(p.nama)}</strong><br><small>${esc(p.kategori)}</small><br><a href="${esc(p.url)}">Lihat Detail</a>`);
        });
        map.fitBounds(bounds, { padding: [35, 35], maxZoom: 16 });
    }
});
</script>
@endpush
