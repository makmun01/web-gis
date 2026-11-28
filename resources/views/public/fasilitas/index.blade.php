@extends('layouts.public')

@section('title', 'Fasilitas Umum Wisata — JUMIANG GIS')

@section('content')
<div class="container py-4 py-lg-5">
    <div class="mb-4">
        <h1 class="h2 fw-bold mb-1">Fasilitas Umum Kawasan Pantai Jumiang</h1>
        <p class="text-muted mb-0">Informasi kondisi dan lokasi sarana penunjang wisatawan seperti toilet, musala, tempat parkir, tempat istirahat, dan gazebo.</p>
    </div>

    <div class="card card-coastal p-3 mb-4">
        <form method="GET" action="{{ route('fasilitas.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Cari Fasilitas</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Toilet, musala, gazebo...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Jenis Fasilitas</label>
                <select name="jenis" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    @foreach ($jenisList as $jenis)
                        <option value="{{ $jenis }}" @selected(request('jenis') === $jenis)>{{ $jenis }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Kondisi</label>
                <select name="kondisi" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach (\App\Models\Fasilitas::KONDISI_OPTIONS as $key => $label)
                        <option value="{{ $key }}" @selected(request('kondisi') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Lokasi</label>
                <select name="lokasi" class="form-select form-select-sm">
                    <option value="">Semua Lokasi</option>
                    @foreach ($lokasis as $lok)
                        <option value="{{ $lok->id }}" @selected(request('lokasi') == $lok->id)>{{ str($lok->nama_lokasi)->limit(24) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-teal flex-grow-1">Filter</button>
                <a href="{{ route('fasilitas.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>

    <div class="row g-4">
        @forelse ($fasilitas as $item)
            <div class="col-md-6 col-lg-4">
                <div class="card card-coastal h-100 overflow-hidden">
                    <img src="{{ $item->fotoUrl() }}" class="card-img-cover" alt="{{ $item->nama_fasilitas }}">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2 gap-1">
                            <span class="badge bg-light text-dark border">{{ $item->jenis_fasilitas }}</span>
                            <span class="badge {{ $item->kondisiBadgeClass() }} rounded-pill">{{ $item->kondisiLabel() }}</span>
                        </div>
                        <h5 class="fw-bold">{{ $item->nama_fasilitas }}</h5>
                        <p class="small text-muted flex-grow-1">{{ $item->deskripsi ?: 'Sarana penunjang wisata di kawasan Pantai Jumiang.' }}</p>
                        @if ($item->lokasi)
                            <div class="small text-muted border-top pt-2 mt-2 mb-2">
                                <i class="bi bi-pin-map me-1 text-ocean"></i>{{ $item->lokasi->nama_lokasi }}
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('peta', ['fokus' => $item->lokasi->id]) }}" class="btn btn-outline-teal btn-sm flex-grow-1 rounded-pill">
                                    <i class="bi bi-map me-1"></i>Lihat di Peta
                                </a>
                                <a href="{{ route('destinasi.show', $item->lokasi->id) }}" class="btn btn-outline-secondary btn-sm rounded-pill">Detail Lokasi</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border text-center py-4">Data fasilitas tidak ditemukan.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $fasilitas->links() }}
    </div>
</div>
@endsection
