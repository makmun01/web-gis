@extends('layouts.admin')

@section('title', 'Detail Berita — JUMIANG GIS')
@section('page_title', 'Pratinjau Berita Wisata')

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
    <a href="{{ route('admin.berita.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <a href="{{ route('admin.berita.edit', $berita) }}" class="btn btn-sm btn-teal rounded-pill px-3">
        <i class="bi bi-pencil me-1"></i> Edit Berita
    </a>
</div>

<article class="card card-coastal overflow-hidden" style="max-width: 860px;">
    <img src="{{ $berita->gambarUrl() }}" alt="{{ $berita->judul }}" class="w-100" style="max-height: 360px; object-fit: cover;">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap gap-2 mb-2">
            <span class="badge {{ $berita->status_publikasi === 'published' ? 'bg-success' : 'bg-secondary' }} rounded-pill">
                {{ ucfirst($berita->status_publikasi) }}
            </span>
            <span class="badge bg-light text-dark border">Slug: {{ $berita->slug }}</span>
        </div>
        <h3 class="fw-bold mb-2">{{ $berita->judul }}</h3>
        <div class="small text-muted mb-4">
            <i class="bi bi-calendar3 me-1"></i>{{ $berita->tanggal_publikasi?->translatedFormat('d F Y') }}
            &bull; <i class="bi bi-person me-1"></i>Penulis: {{ $berita->authorDisplayName() }}
            @if ($berita->penulis)
                &bull; Akun pembuat: {{ $berita->penulis->username }}
            @endif
        </div>
        <div class="lh-lg" style="white-space: pre-line;">{{ $berita->isi }}</div>
    </div>
</article>
@endsection
