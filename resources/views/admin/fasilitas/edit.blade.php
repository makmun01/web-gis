@extends('layouts.admin')

@section('title', 'Edit Fasilitas — JUMIANG GIS')
@section('page_title', 'Edit Data Fasilitas')

@section('content')
<div class="card card-coastal p-4" style="max-width: 780px;">
    <form action="{{ route('admin.fasilitas.update', $fasilitas) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3 mb-3">
            <div class="col-md-7">
                <label for="nama_fasilitas" class="form-label fw-semibold small">Nama Fasilitas <span class="text-danger">*</span></label>
                <input type="text" id="nama_fasilitas" name="nama_fasilitas" value="{{ old('nama_fasilitas', $fasilitas->nama_fasilitas) }}" class="form-control" required>
            </div>
            <div class="col-md-5">
                <label for="jenis_fasilitas" class="form-label fw-semibold small">Jenis Fasilitas <span class="text-danger">*</span></label>
                <input type="text" id="jenis_fasilitas" name="jenis_fasilitas" list="jenisFasilitasOptions" value="{{ old('jenis_fasilitas', $fasilitas->jenis_fasilitas) }}" class="form-control" required>
                <datalist id="jenisFasilitasOptions">
                    @foreach (\App\Models\Fasilitas::JENIS_OPTIONS as $opt)
                        <option value="{{ $opt }}">
                    @endforeach
                </datalist>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-5">
                <label for="lokasi_id" class="form-label fw-semibold small">Lokasi Fasilitas <span class="text-danger">*</span></label>
                <select id="lokasi_id" name="lokasi_id" class="form-select" required>
                    @foreach ($lokasis as $lok)
                        <option value="{{ $lok->id }}" @selected(old('lokasi_id', $fasilitas->lokasi_id) == $lok->id)>{{ $lok->nama_lokasi }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="kondisi" class="form-label fw-semibold small">Kondisi Fasilitas <span class="text-danger">*</span></label>
                <select id="kondisi" name="kondisi" class="form-select" required>
                    @foreach (\App\Models\Fasilitas::KONDISI_OPTIONS as $key => $label)
                        <option value="{{ $key }}" @selected(old('kondisi', $fasilitas->kondisi) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="status_publikasi" class="form-label fw-semibold small">Status Publikasi <span class="text-danger">*</span></label>
                <select id="status_publikasi" name="status_publikasi" class="form-select" required>
                    <option value="published" @selected(old('status_publikasi', $fasilitas->status_publikasi) === 'published')>Published</option>
                    <option value="draft" @selected(old('status_publikasi', $fasilitas->status_publikasi) === 'draft')>Draft</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label fw-semibold small">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $fasilitas->deskripsi) }}</textarea>
        </div>

        <div class="mb-4">
            <label for="foto" class="form-label fw-semibold small">Foto Fasilitas (JPG, JPEG, PNG, WEBP maks. 2 MB)</label>
            <input type="file" id="foto" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            @if ($fasilitas->foto)
                <img src="{{ $fasilitas->fotoUrl() }}" alt="Preview" class="rounded border mt-2" style="height: 80px; object-fit: cover;">
            @endif
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-teal rounded-pill px-4">Perbarui Fasilitas</button>
        </div>
    </form>
</div>
@endsection
