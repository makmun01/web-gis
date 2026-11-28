@extends('layouts.public')

@section('title', 'Berita Wisata — JUMIANG GIS')

@section('content')
<div class="container py-4 py-lg-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h2 fw-bold mb-1">Berita &amp; Informasi Wisata Pantai Jumiang</h1>
            <p class="text-muted mb-0">Kabar terbaru pengelolaan wisata, agenda pesisir, dan panduan kunjungan.</p>
        </div>
        <form method="GET" action="{{ route('berita.index') }}" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari berita...">
            <button type="submit" class="btn btn-teal">Cari</button>
        </form>
    </div>

    <div class="row g-4">
        @forelse ($beritas as $berita)
            <div class="col-md-6 col-lg-4">
                <div class="card card-coastal h-100 overflow-hidden">
                    <img src="{{ $berita->gambarUrl() }}" class="card-img-cover" alt="{{ $berita->judul }}">
                    <div class="card-body d-flex flex-column">
                        <div class="small text-muted mb-2">
                            <i class="bi bi-calendar3 me-1"></i>{{ $berita->tanggal_publikasi?->translatedFormat('d F Y') }}
                            &bull; {{ $berita->authorDisplayName() }}
                        </div>
                        <h5 class="fw-bold">{{ $berita->judul }}</h5>
                        <p class="small text-muted flex-grow-1">{{ str(strip_tags($berita->isi))->limit(130) }}</p>
                        <a href="{{ route('berita.show', $berita->id) }}" class="btn btn-teal btn-sm rounded-pill align-self-start">
                            Baca Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border text-center py-4">Belum ada berita yang dipublikasikan.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $beritas->links() }}
    </div>
</div>
@endsection
