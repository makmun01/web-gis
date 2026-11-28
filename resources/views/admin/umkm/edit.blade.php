@extends('layouts.admin')

@section('title', 'Edit UMKM — JUMIANG GIS')
@section('page_title', 'Edit Data UMKM')

@section('content')
<div class="card card-coastal p-4" style="max-width: 780px;">
    <form action="{{ route('admin.umkm.update', $umkm) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3 mb-3">
            <div class="col-md-7">
                <label for="nama_usaha" class="form-label fw-semibold small">Nama Usaha <span class="text-danger">*</span></label>
                <input type="text" id="nama_usaha" name="nama_usaha" value="{{ old('nama_usaha', $umkm->nama_usaha) }}" class="form-control" required>
            </div>
            <div class="col-md-5">
                <label for="jenis_usaha" class="form-label fw-semibold small">Jenis Usaha <span class="text-danger">*</span></label>
                <input type="text" id="jenis_usaha" name="jenis_usaha" list="jenisUmkmOptions" value="{{ old('jenis_usaha', $umkm->jenis_usaha) }}" class="form-control" required>
                <datalist id="jenisUmkmOptions">
                    @foreach (\App\Models\Umkm::JENIS_OPTIONS as $opt)
                        <option value="{{ $opt }}">
                    @endforeach
                </datalist>
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="nama_pemilik" class="form-label fw-semibold small">Nama Pemilik <span class="text-danger">*</span></label>
                <input type="text" id="nama_pemilik" name="nama_pemilik" value="{{ old('nama_pemilik', $umkm->nama_pemilik) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label for="nomor_telepon" class="form-label fw-semibold small">Nomor Telepon / WhatsApp</label>
                <input type="text" id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon', $umkm->nomor_telepon) }}" class="form-control">
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-8">
                <label for="lokasi_id" class="form-label fw-semibold small">Lokasi Usaha <span class="text-danger">*</span></label>
                <select id="lokasi_id" name="lokasi_id" class="form-select" required>
                    @foreach ($lokasis as $lok)
                        <option value="{{ $lok->id }}" @selected(old('lokasi_id', $umkm->lokasi_id) == $lok->id)>{{ $lok->nama_lokasi }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="status_publikasi" class="form-label fw-semibold small">Status Publikasi <span class="text-danger">*</span></label>
                <select id="status_publikasi" name="status_publikasi" class="form-select" required>
                    <option value="published" @selected(old('status_publikasi', $umkm->status_publikasi) === 'published')>Published</option>
                    <option value="draft" @selected(old('status_publikasi', $umkm->status_publikasi) === 'draft')>Draft</option>
                </select>
            </div>
        </div>
        <div class="mb-3">
            <label for="deskripsi" class="form-label fw-semibold small">Deskripsi Usaha</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $umkm->deskripsi) }}</textarea>
        </div>
        <div class="mb-3">
            <label for="foto_produk" class="form-label fw-semibold small">Foto Produk (JPG, JPEG, PNG, WEBP maks. 2 MB)</label>
            <input type="file" id="foto_produk" name="foto_produk" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            @if ($umkm->foto_produk)
                <img src="{{ $umkm->fotoUrl() }}" alt="Preview" class="rounded border mt-2" style="height: 80px; object-fit: cover;">
            @endif
        </div>
        <div class="form-check mb-4">
            <input type="checkbox" class="form-check-input" id="is_rekomendasi" name="is_rekomendasi" value="1" @checked(old('is_rekomendasi', $umkm->is_rekomendasi))>
            <label class="form-check-label small fw-semibold" for="is_rekomendasi">Tampilkan sebagai Rekomendasi UMKM di Beranda</label>
        </div>
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.umkm.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-teal rounded-pill px-4">Perbarui UMKM</button>
        </div>
    </form>
</div>
@endsection
