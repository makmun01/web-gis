@extends('layouts.public')

@section('title', $lokasi->nama_lokasi.' — JUMIANG GIS')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
@endpush

@section('content')
<div class="container py-4 py-lg-5">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('lokasi.index') }}">Lokasi</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $lokasi->nama_lokasi }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card card-coastal overflow-hidden mb-4">
                <img src="{{ $lokasi->fotoUrl() }}" alt="{{ $lokasi->nama_lokasi }}" class="w-100" style="max-height: 400px; object-fit: cover;">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="badge rounded-pill px-3 py-2" style="background-color: {{ $lokasi->kategori?->warna ?? '#0f766e' }}">
                            <i class="bi {{ $lokasi->kategori?->ikon ?? 'bi-geo-alt' }} me-1"></i>{{ $lokasi->kategori?->nama_kategori }}
                        </span>
                        @if ($lokasi->is_unggulan)
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2">
                                <i class="bi bi-star-fill me-1"></i>Destinasi Unggulan
                            </span>
                        @endif
                    </div>

                    <h1 class="h2 fw-bold mb-3">{{ $lokasi->nama_lokasi }}</h1>
                    <p class="text-muted mb-3"><i class="bi bi-geo-alt-fill text-teal me-2"></i>{{ $lokasi->alamat }}</p>
                    <div class="lh-lg" style="white-space: pre-line;">{{ $lokasi->deskripsi }}</div>
                </div>
            </div>

            {{-- Fasilitas di Lokasi Ini --}}
            <div class="card card-coastal p-4 mb-4">
                <h4 class="fw-bold mb-3"><i class="bi bi-building-check text-ocean me-2"></i>Fasilitas di Lokasi Ini</h4>
                @if ($lokasi->fasilitas->isNotEmpty())
                    <div class="row g-3">
                        @foreach ($lokasi->fasilitas as $fas)
                            <div class="col-md-6">
                                <div class="border rounded-3 p-3 h-100 bg-light bg-opacity-50">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <h6 class="fw-bold mb-0">{{ $fas->nama_fasilitas }}</h6>
                                        <span class="badge {{ $fas->kondisiBadgeClass() }} rounded-pill">{{ $fas->kondisiLabel() }}</span>
                                    </div>
                                    <p class="small text-muted mb-0">{{ $fas->deskripsi }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted small mb-0">Belum ada data fasilitas yang tercatat pada titik lokasi ini.</p>
                @endif
            </div>

            {{-- UMKM di Lokasi Ini --}}
            <div class="card card-coastal p-4">
                <h4 class="fw-bold mb-3"><i class="bi bi-shop text-success me-2"></i>UMKM &amp; Kuliner Terkait</h4>
                @if ($lokasi->umkm->isNotEmpty())
                    <div class="row g-3">
                        @foreach ($lokasi->umkm as $umkm)
                            <div class="col-md-6">
                                <div class="border rounded-3 p-3 h-100 bg-light bg-opacity-50">
                                    <span class="badge bg-success bg-opacity-10 text-success mb-1">{{ $umkm->jenis_usaha }}</span>
                                    <h6 class="fw-bold mb-1">{{ $umkm->nama_usaha }}</h6>
                                    <div class="small text-muted mb-1"><i class="bi bi-person me-1"></i>{{ $umkm->nama_pemilik }}</div>
                                    @if ($umkm->nomor_telepon)
                                        <div class="small text-muted mb-2"><i class="bi bi-telephone me-1"></i>{{ $umkm->nomor_telepon }}</div>
                                    @endif
                                    <p class="small text-muted mb-0">{{ $umkm->deskripsi }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted small mb-0">Belum ada data UMKM yang terdaftar pada titik lokasi ini.</p>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-coastal p-3 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-map me-2 text-teal"></i>Posisi Geografis</h5>
                <div id="detailMiniMap" class="mini-map-wrapper mb-3" style="height: 280px;"></div>
                <div class="small bg-light rounded-3 p-2 mb-3">
                    <div><strong>Latitude:</strong> <code>{{ $lokasi->latitude }}</code></div>
                    <div><strong>Longitude:</strong> <code>{{ $lokasi->longitude }}</code></div>
                    <div><strong>SRID:</strong> <code>EPSG:4326 (WGS 84)</code></div>
                </div>
                <div class="d-grid gap-2">
                    <a href="{{ $lokasi->googleMapsUrl() }}" target="_blank" rel="noopener" class="btn btn-teal rounded-pill">
                        <i class="bi bi-sign-turn-right-fill me-1"></i> Navigasi Google Maps
                    </a>
                    <a href="{{ route('peta', ['fokus' => $lokasi->id]) }}" class="btn btn-outline-teal rounded-pill">
                        <i class="bi bi-globe2 me-1"></i> Lihat di Peta
                    </a>
                </div>
            </div>

            <div class="card card-coastal p-3">
                <h6 class="fw-bold mb-3">Lokasi Lainnya</h6>
                <div class="d-grid gap-2">
                    @foreach ($lokasiLainnya as $other)
                        <a href="{{ route('lokasi.show', $other->id) }}" class="text-decoration-none p-2 rounded-3 border bg-light bg-opacity-50 d-block">
                            <div class="fw-semibold small text-dark">{{ $other->nama_lokasi }}</div>
                            <small class="text-muted">{{ $other->kategori?->nama_kategori }}</small>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const lat = {{ $lokasi->latitude }};
    const lng = {{ $lokasi->longitude }};
    const map = L.map('detailMiniMap').setView([lat, lng], 16);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    const icon = L.divIcon({
        className: 'custom-div-icon',
        html: `<div class="custom-marker-pin" style="background-color: {{ $lokasi->kategori?->warna ?? '#0f766e' }};"><i class="bi {{ $lokasi->kategori?->ikon ?? 'bi-geo-alt-fill' }}"></i></div>`,
        iconSize: [36, 36],
        iconAnchor: [18, 36]
    });

    L.marker([lat, lng], { icon }).addTo(map)
        .bindPopup(`<strong>{{ addslashes($lokasi->nama_lokasi) }}</strong>`)
        .openPopup();
});
</script>
@endpush
