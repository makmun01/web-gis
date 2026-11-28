@extends('layouts.admin')

@section('title', 'Detail UMKM — JUMIANG GIS')
@section('page_title', 'Detail Informasi UMKM')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
@endpush

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
    <a href="{{ route('admin.umkm.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('admin.umkm.edit', $umkm) }}" class="btn btn-sm btn-teal rounded-pill px-3">
            <i class="bi bi-pencil me-1"></i> Edit UMKM
        </a>
    @endif
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card card-coastal p-4 h-100">
            <div class="row g-4 align-items-center">
                <div class="col-md-5">
                    <img src="{{ $umkm->fotoUrl() }}" alt="{{ $umkm->nama_usaha }}" class="img-fluid rounded-3 border w-100" style="max-height: 240px; object-fit: cover;">
                </div>
                <div class="col-md-7">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill">{{ $umkm->jenis_usaha }}</span>
                        <span class="badge {{ $umkm->status_publikasi === 'published' ? 'bg-success' : 'bg-secondary' }} rounded-pill">{{ ucfirst($umkm->status_publikasi) }}</span>
                        @if ($umkm->is_rekomendasi)
                            <span class="badge bg-warning text-dark rounded-pill">Rekomendasi</span>
                        @endif
                    </div>
                    <h4 class="fw-bold mb-2">{{ $umkm->nama_usaha }}</h4>
                    <p class="small text-muted mb-1"><i class="bi bi-person me-1"></i>Pemilik: <strong>{{ $umkm->nama_pemilik }}</strong></p>
                    <p class="small text-muted mb-1"><i class="bi bi-telephone me-1"></i>Kontak: {{ $umkm->nomor_telepon ?: '-' }}</p>
                    <p class="small text-muted mb-3"><i class="bi bi-geo-alt me-1"></i>Lokasi: {{ $umkm->lokasi?->nama_lokasi ?? '-' }}</p>
                    <p class="small mb-0">{{ $umkm->deskripsi ?: 'Tidak ada deskripsi tambahan.' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-coastal p-3 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-map text-teal me-2"></i>Posisi Geografis Gerai</h6>
            @if ($umkm->lokasi)
                <div id="umkmMiniMap" class="mini-map-wrapper mb-2" style="height: 240px;"></div>
                <div class="small text-muted">
                    Koordinat: <code>{{ $umkm->lokasi->latitude }}, {{ $umkm->lokasi->longitude }}</code>
                </div>
            @else
                <p class="small text-muted mb-0">Lokasi belum terhubung.</p>
            @endif
        </div>
    </div>
</div>
@endsection

@if ($umkm->lokasi)
    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const lat = {{ $umkm->lokasi->latitude }};
        const lng = {{ $umkm->lokasi->longitude }};
        const map = L.map('umkmMiniMap').setView([lat, lng], 16);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(map);
        L.marker([lat, lng]).addTo(map).bindPopup(`<strong>{{ addslashes($umkm->nama_usaha) }}</strong>`).openPopup();
    });
    </script>
    @endpush
@endif
