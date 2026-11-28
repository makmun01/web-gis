@extends('layouts.admin')

@section('title', 'Tambah Kategori — JUMIANG GIS')
@section('page_title', 'Tambah Kategori')

@section('content')
<div class="card card-coastal p-4" style="max-width: 720px;">
    <form action="{{ route('admin.kategori.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama_kategori" class="form-label fw-semibold small">Nama Kategori <span class="text-danger">*</span></label>
            <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}" class="form-control" required>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-7">
                <label for="ikon" class="form-label fw-semibold small">Kelas Ikon Bootstrap Icons <span class="text-danger">*</span></label>
                <input type="text" id="ikon" name="ikon" value="{{ old('ikon', 'bi-geo-alt-fill') }}" class="form-control" required placeholder="Contoh: bi-water, bi-shop, bi-p-circle-fill">
                <div class="form-text">Gunakan nama kelas ikon dari Bootstrap Icons (mis. <code>bi-water</code>).</div>
            </div>
            <div class="col-md-5">
                <label for="warna" class="form-label fw-semibold small">Warna Marker <span class="text-danger">*</span></label>
                <input type="color" id="warna" name="warna" value="{{ old('warna', '#0f766e') }}" class="form-control form-control-color w-100" required>
            </div>
        </div>
        <div class="mb-4">
            <label for="deskripsi" class="form-label fw-semibold small">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control">{{ old('deskripsi') }}</textarea>
        </div>
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-teal rounded-pill px-4">Simpan Kategori</button>
        </div>
    </form>
</div>
@endsection
