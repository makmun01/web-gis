@extends('layouts.admin')

@section('title', 'Detail Fasilitas — JUMIANG GIS')
@section('page_title', 'Detail Fasilitas Wisata')

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
    <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <a href="{{ route('admin.fasilitas.edit', $fasilitas) }}" class="btn btn-sm btn-teal rounded-pill px-3">
        <i class="bi bi-pencil me-1"></i> Edit Fasilitas
    </a>
</div>

<div class="card card-coastal p-4" style="max-width: 820px;">
    <div class="row g-4 align-items-center">
        <div class="col-md-5">
            <img src="{{ $fasilitas->fotoUrl() }}" alt="{{ $fasilitas->nama_fasilitas }}" class="img-fluid rounded-3 border w-100" style="max-height: 240px; object-fit: cover;">
        </div>
        <div class="col-md-7">
            <div class="d-flex flex-wrap gap-2 mb-2">
                <span class="badge bg-light text-dark border">{{ $fasilitas->jenis_fasilitas }}</span>
                <span class="badge {{ $fasilitas->kondisiBadgeClass() }} rounded-pill">{{ $fasilitas->kondisiLabel() }}</span>
                <span class="badge {{ $fasilitas->status_publikasi === 'published' ? 'bg-success' : 'bg-secondary' }} rounded-pill">
                    {{ ucfirst($fasilitas->status_publikasi) }}
                </span>
            </div>
            <h4 class="fw-bold mb-2">{{ $fasilitas->nama_fasilitas }}</h4>
            @if ($fasilitas->lokasi)
                <p class="small text-muted mb-2">
                    <i class="bi bi-geo-alt-fill text-teal me-1"></i>
                    <a href="{{ route('admin.lokasi.show', $fasilitas->lokasi) }}" class="text-decoration-none fw-semibold">
                        {{ $fasilitas->lokasi->nama_lokasi }}
                    </a>
                    ({{ $fasilitas->lokasi->latitude }}, {{ $fasilitas->lokasi->longitude }})
                </p>
            @endif
            <p class="small lh-lg mb-0">{{ $fasilitas->deskripsi ?: 'Tidak ada deskripsi tambahan.' }}</p>
        </div>
    </div>
</div>
@endsection
