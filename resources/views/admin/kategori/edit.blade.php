@extends('layouts.admin')

@section('title', 'Edit Kategori — JUMIANG GIS')
@section('page_title', 'Edit Kategori')

@section('content')
<div class="card card-coastal p-4" style="max-width: 720px;">
    <form action="{{ route('admin.kategori.update', $kategori) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nama_kategori" class="form-label fw-semibold small">Nama Kategori <span class="text-danger">*</span></label>
            <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" class="form-control" required>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-7">
                <label for="ikon" class="form-label fw-semibold small">Kelas Ikon Bootstrap Icons <span class="text-danger">*</span></label>
                <input type="text" id="ikon" name="ikon" value="{{ old('ikon', $kategori->ikon) }}" class="form-control" required>
            </div>
            <div class="col-md-5">
                <label for="warna" class="form-label fw-semibold small">Warna Marker <span class="text-danger">*</span></label>
                <input type="color" id="warna" name="warna" value="{{ old('warna', $kategori->warna) }}" class="form-control form-control-color w-100" required>
            </div>
        </div>
        <div class="mb-4">
            <label for="deskripsi" class="form-label fw-semibold small">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
        </div>
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-teal rounded-pill px-4">Perbarui Kategori</button>
        </div>
    </form>
</div>
@endsection
