@extends('layouts.public')

@section('title', 'UMKM & Kuliner — JUMIANG GIS')

@section('content')
<div class="container py-4 py-lg-5">
    <div class="mb-4">
        <h1 class="h2 fw-bold mb-1">UMKM &amp; Kuliner Sekitar Pantai Jumiang</h1>
        <p class="text-muted mb-0">Dukung ekonomi masyarakat pesisir Pamekasan dengan mengunjungi sentra kuliner dan gerai oleh-oleh lokal.</p>
    </div>

    <div class="card card-coastal p-3 mb-4">
        <form method="GET" action="{{ route('umkm.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Cari UMKM</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama usaha, produk, atau pemilik...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Jenis Usaha</label>
                <select name="jenis" class="form-select">
                    <option value="">Semua Jenis</option>
                    @foreach ($jenisList as $jenis)
                        <option value="{{ $jenis }}" @selected(request('jenis') === $jenis)>{{ $jenis }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Titik Lokasi</label>
                <select name="lokasi" class="form-select">
                    <option value="">Semua</option>
                    @foreach ($lokasis as $lok)
                        <option value="{{ $lok->id }}" @selected(request('lokasi') == $lok->id)>{{ str($lok->nama_lokasi)->limit(24) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-teal flex-grow-1"><i class="bi bi-search me-1"></i> Cari</button>
                <a href="{{ route('umkm.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>

    <div class="row g-4">
        @forelse ($umkms as $umkm)
            <div class="col-md-6 col-lg-4">
                <div class="card card-coastal h-100 overflow-hidden">
                    <img src="{{ $umkm->fotoUrl() }}" class="card-img-cover" alt="{{ $umkm->nama_usaha }}">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill">{{ $umkm->jenis_usaha }}</span>
                            @if ($umkm->is_rekomendasi)
                                <span class="badge bg-warning text-dark rounded-pill"><i class="bi bi-award me-1"></i>Rekomendasi</span>
                            @endif
                        </div>
                        <h5 class="fw-bold">{{ $umkm->nama_usaha }}</h5>
                        <p class="small text-muted flex-grow-1">{{ $umkm->deskripsi }}</p>
                        <div class="small text-muted mb-2">
                            <div><i class="bi bi-person me-1 text-teal"></i>Pemilik: {{ $umkm->nama_pemilik }}</div>
                            @if ($umkm->nomor_telepon)
                                <div><i class="bi bi-telephone me-1 text-teal"></i>{{ $umkm->nomor_telepon }}</div>
                            @endif
                        </div>
                        @if ($umkm->lokasi)
                            <div class="small text-muted mb-2">
                                <i class="bi bi-geo-alt me-1 text-ocean"></i>{{ $umkm->lokasi->nama_lokasi }}
                            </div>
                            <div class="d-flex gap-2 mt-2 pt-2 border-top">
                                <a href="{{ route('peta', ['fokus' => $umkm->lokasi->id]) }}" class="btn btn-teal btn-sm flex-grow-1 rounded-pill">
                                    <i class="bi bi-map me-1"></i>Lihat Lokasi di Peta
                                </a>
                                <a href="{{ route('destinasi.show', $umkm->lokasi->id) }}" class="btn btn-outline-teal btn-sm rounded-pill">Detail</a>
                                <a href="{{ $umkm->lokasi->googleMapsUrl() }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm rounded-pill" title="Arahkan ke Google Maps">
                                    <i class="bi bi-sign-turn-right"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border text-center py-4">Data UMKM tidak ditemukan.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $umkms->links() }}
    </div>
</div>
@endsection
