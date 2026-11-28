@extends('layouts.admin')

@section('title', 'Tulis Berita — JUMIANG GIS')
@section('page_title', 'Tulis Berita Baru')

@section('content')
<div class="card card-coastal p-4" style="max-width: 840px;">
    <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="judul" class="form-label fw-semibold small">Judul Berita <span class="text-danger">*</span></label>
            <input type="text" id="judul" name="judul" value="{{ old('judul') }}" class="form-control" required>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="slug" class="form-label fw-semibold small">Slug URL (Opsional)</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug') }}" class="form-control" placeholder="Otomatis dari judul jika dikosongkan">
            </div>
            <div class="col-md-6">
                <label for="nama_penulis" class="form-label fw-semibold small">Nama Penulis</label>
                <input type="text" id="nama_penulis" name="nama_penulis" value="{{ old('nama_penulis', auth()->user()->name) }}" class="form-control">
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="tanggal_publikasi" class="form-label fw-semibold small">Tanggal Publikasi <span class="text-danger">*</span></label>
                <input type="date" id="tanggal_publikasi" name="tanggal_publikasi" value="{{ old('tanggal_publikasi', now()->toDateString()) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label for="status_publikasi" class="form-label fw-semibold small">Status Publikasi <span class="text-danger">*</span></label>
                <select id="status_publikasi" name="status_publikasi" class="form-select" required>
                    <option value="published" @selected(old('status_publikasi', 'published') === 'published')>Published</option>
                    <option value="draft" @selected(old('status_publikasi') === 'draft')>Draft</option>
                </select>
            </div>
        </div>
        <div class="mb-3">
            <label for="isi" class="form-label fw-semibold small">Isi Berita <span class="text-danger">*</span></label>
            <textarea id="isi" name="isi" rows="7" class="form-control" required>{{ old('isi') }}</textarea>
        </div>
        <div class="mb-4">
            <label for="gambar" class="form-label fw-semibold small">Gambar Utama (JPG, JPEG, PNG, WEBP maks. 2 MB)</label>
            <input type="file" id="gambar" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
        </div>
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.berita.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-teal rounded-pill px-4">Simpan Berita</button>
        </div>
    </form>
</div>
@endsection
