@extends('layouts.public')

@section('title', 'Destinasi Wisata Pantai Jumiang — JUMIANG GIS')

@section('content')
<div class="container py-4 py-lg-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h2 fw-bold mb-1">Destinasi &amp; Lokasi Wisata Pantai Jumiang</h1>
            <p class="text-muted mb-0">Temukan spot wisata bahari, fasilitas umum, kuliner, UMKM, dan akses jalan terpetakan.</p>
        </div>
        <a href="{{ route('peta') }}" class="btn btn-teal rounded-pill px-4">
            <i class="bi bi-map me-1"></i> Jelajahi Peta GIS
        </a>
    </div>

    <div class="card card-coastal p-3 mb-4">
        <form method="GET" action="{{ route('destinasi.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold mb-1">Cari Destinasi</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama lokasi atau alamat...">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Filter Kategori</label>
                <select name="kategori" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kat)
                        <option value="{{ $kat->id }}" @selected(request('kategori') == $kat->id)>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-teal flex-grow-1"><i class="bi bi-search me-1"></i> Cari</button>
                <a href="{{ route('destinasi.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>

    <div class="row g-4">
        @forelse ($lokasis as $lokasi)
            <div class="col-md-6 col-lg-4">
                <div class="card card-coastal h-100 overflow-hidden">
                    <img src="{{ $lokasi->fotoUrl() }}" class="card-img-cover" alt="{{ $lokasi->nama_lokasi }}">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge rounded-pill" style="background-color: {{ $lokasi->kategori?->warna ?? '#0f766e' }}">
                                <i class="bi {{ $lokasi->kategori?->ikon ?? 'bi-geo-alt' }} me-1"></i>{{ $lokasi->kategori?->nama_kategori }}
                            </span>
                            <small class="text-muted">
                                {{ $lokasi->fasilitas_count }} Fasilitas &bull; {{ $lokasi->umkm_count }} UMKM
                            </small>
                        </div>
                        <h5 class="fw-bold">{{ $lokasi->nama_lokasi }}</h5>
                        <p class="small text-muted flex-grow-1">{{ str($lokasi->deskripsi)->limit(120) }}</p>
                        <div class="small text-muted mb-3">
                            <i class="bi bi-geo-alt me-1 text-teal"></i>{{ $lokasi->alamat }}
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('destinasi.show', $lokasi->id) }}" class="btn btn-teal btn-sm flex-grow-1 rounded-pill">Detail</a>
                            <a href="{{ route('peta', ['fokus' => $lokasi->id]) }}" class="btn btn-outline-teal btn-sm rounded-pill" title="Lihat di Peta GIS">
                                <i class="bi bi-map"></i>
                            </a>
                            <a href="{{ $lokasi->googleMapsUrl() }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm rounded-pill" title="Navigasi Google Maps">
                                <i class="bi bi-sign-turn-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border text-center py-4">Tidak ada destinasi wisata yang ditemukan.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $lokasis->links() }}
    </div>
</div>
@endsection
