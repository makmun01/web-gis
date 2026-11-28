@extends('layouts.admin')

@section('title', 'Detail Lokasi — JUMIANG GIS')
@section('page_title', 'Detail Data Lokasi')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
@endpush

@section('content')
<div class="mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <a href="{{ route('admin.lokasi.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Lokasi
    </a>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.lokasi.edit', $lokasi) }}" class="btn btn-sm btn-teal rounded-pill px-3">
            <i class="bi bi-pencil me-1"></i> Edit Lokasi
        </a>
        <a href="{{ $lokasi->googleMapsUrl() }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary rounded-pill px-3">
            <i class="bi bi-sign-turn-right me-1"></i> Google Maps
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card card-coastal overflow-hidden mb-4">
            <img src="{{ $lokasi->fotoUrl() }}" alt="{{ $lokasi->nama_lokasi }}" class="w-100" style="max-height: 340px; object-fit: cover;">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge rounded-pill px-3 py-2" style="background-color: {{ $lokasi->kategori?->warna ?? '#0f766e' }}">
                        <i class="bi {{ $lokasi->kategori?->ikon ?? 'bi-geo-alt' }} me-1"></i>{{ $lokasi->kategori?->nama_kategori }}
                    </span>
                    <span class="badge {{ $lokasi->status_publikasi === 'published' ? 'bg-success' : 'bg-secondary' }} rounded-pill px-3 py-2">
                        {{ ucfirst($lokasi->status_publikasi) }}
                    </span>
                    @if ($lokasi->is_unggulan)
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Destinasi Unggulan</span>
                    @endif
                </div>
                <h3 class="fw-bold mb-2">{{ $lokasi->nama_lokasi }}</h3>
                <p class="text-muted small mb-3"><i class="bi bi-geo-alt-fill text-teal me-1"></i>{{ $lokasi->alamat }}</p>
                <div class="small lh-lg" style="white-space: pre-line;">{{ $lokasi->deskripsi }}</div>
                <hr>
                <div class="row small text-muted g-2">
                    <div class="col-sm-6"><strong>Diinput oleh:</strong> {{ $lokasi->user?->name ?? '-' }}</div>
                    <div class="col-sm-6"><strong>Dibuat:</strong> {{ $lokasi->created_at?->format('d M Y H:i') }}</div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="card card-coastal p-3 h-100">
                    <h6 class="fw-bold mb-2"><i class="bi bi-building-check text-ocean me-1"></i>Fasilitas ({{ $lokasi->fasilitas->count() }})</h6>
                    <ul class="list-unstyled small mb-0 d-grid gap-1">
                        @forelse ($lokasi->fasilitas as $f)
                            <li class="d-flex justify-content-between">
                                <span>{{ $f->nama_fasilitas }}</span>
                                <span class="badge {{ $f->kondisiBadgeClass() }}">{{ $f->kondisiLabel() }}</span>
                            </li>
                        @empty
                            <li class="text-muted">Belum ada fasilitas terkait.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-coastal p-3 h-100">
                    <h6 class="fw-bold mb-2"><i class="bi bi-shop text-success me-1"></i>UMKM ({{ $lokasi->umkm->count() }})</h6>
                    <ul class="list-unstyled small mb-0 d-grid gap-1">
                        @forelse ($lokasi->umkm as $u)
                            <li>{{ $u->nama_usaha }} <span class="text-muted">({{ $u->jenis_usaha }})</span></li>
                        @empty
                            <li class="text-muted">Belum ada UMKM terkait.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-coastal p-3">
            <h6 class="fw-bold mb-3"><i class="bi bi-map text-teal me-2"></i>Koordinat Spasial PostGIS</h6>
            <div id="adminDetailMap" class="mini-map-wrapper mb-3" style="height: 320px;"></div>
            <div class="bg-light rounded-3 p-3 small d-grid gap-1">
                <div><strong>Latitude:</strong> <code>{{ $lokasi->latitude }}</code></div>
                <div><strong>Longitude:</strong> <code>{{ $lokasi->longitude }}</code></div>
                <div><strong>Geometry PostGIS:</strong> <code>{{ $postgisInfo->wkt ?? "POINT({$lokasi->longitude} {$lokasi->latitude})" }}</code></div>
                <div><strong>SRID:</strong> <code>{{ $postgisInfo->srid ?? 4326 }}</code></div>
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
    const map = L.map('adminDetailMap').setView([lat, lng], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);
    L.marker([lat, lng]).addTo(map).bindPopup(`<strong>{{ addslashes($lokasi->nama_lokasi) }}</strong>`).openPopup();
});
</script>
@endpush
