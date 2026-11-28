@extends('layouts.public')

@section('title', $berita->judul.' — JUMIANG GIS')

@section('content')
<div class="container py-4 py-lg-5">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('berita.index') }}">Berita</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ str($berita->judul)->limit(45) }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <article class="card card-coastal overflow-hidden">
                <img src="{{ $berita->gambarUrl() }}" alt="{{ $berita->judul }}" class="w-100" style="max-height: 400px; object-fit: cover;">
                <div class="card-body p-4">
                    <div class="small text-muted mb-2">
                        <i class="bi bi-calendar3 me-1"></i>{{ $berita->tanggal_publikasi?->translatedFormat('d F Y') }}
                        &bull; <i class="bi bi-person me-1"></i>{{ $berita->authorDisplayName() }}
                    </div>
                    <h1 class="h2 fw-bold mb-4">{{ $berita->judul }}</h1>
                    <div class="lh-lg" style="white-space: pre-line;">{{ $berita->isi }}</div>
                </div>
            </article>
        </div>

        <div class="col-lg-4">
            <div class="card card-coastal p-3">
                <h6 class="fw-bold mb-3">Berita Lainnya</h6>
                <div class="d-grid gap-2">
                    @forelse ($beritaLainnya as $other)
                        <a href="{{ route('berita.show', $other->id) }}" class="text-decoration-none p-2 rounded-3 border bg-light bg-opacity-50 d-block">
                            <div class="fw-semibold small text-dark">{{ $other->judul }}</div>
                            <small class="text-muted">{{ $other->tanggal_publikasi?->translatedFormat('d M Y') }}</small>
                        </a>
                    @empty
                        <p class="small text-muted mb-0">Belum ada berita lainnya.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
