@extends('layouts.admin')

@section('title', 'Kelola Profil Wisata — JUMIANG GIS')
@section('page_title', 'Profil Kawasan Wisata Pantai Jumiang')

@section('content')
<div class="card card-coastal p-4">
    <form action="{{ route('admin.profil-wisata.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="judul" class="form-label fw-semibold small">Judul Halaman Profil <span class="text-danger">*</span></label>
                <input type="text" id="judul" name="judul" value="{{ old('judul', $profil?->judul ?? 'Profil Kawasan Wisata Bahari Pantai Jumiang') }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label for="subjudul" class="form-label fw-semibold small">Subjudul / Lokasi Administratif</label>
                <input type="text" id="subjudul" name="subjudul" value="{{ old('subjudul', $profil?->subjudul ?? '') }}" class="form-control">
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="sejarah" class="form-label fw-semibold small">Sejarah Pantai Jumiang <span class="text-danger">*</span></label>
                <textarea id="sejarah" name="sejarah" rows="4" class="form-control" required>{{ old('sejarah', $profil?->sejarah ?? '') }}</textarea>
            </div>
            <div class="col-md-6">
                <label for="gambaran_umum" class="form-label fw-semibold small">Gambaran Umum Kawasan <span class="text-danger">*</span></label>
                <textarea id="gambaran_umum" name="gambaran_umum" rows="4" class="form-control" required>{{ old('gambaran_umum', $profil?->gambaran_umum ?? '') }}</textarea>
            </div>
            <div class="col-md-6">
                <label for="daya_tarik" class="form-label fw-semibold small">Daya Tarik Wisata <span class="text-danger">*</span></label>
                <textarea id="daya_tarik" name="daya_tarik" rows="4" class="form-control" required>{{ old('daya_tarik', $profil?->daya_tarik ?? '') }}</textarea>
            </div>
            <div class="col-md-6">
                <label for="potensi_ekonomi" class="form-label fw-semibold small">Potensi Ekonomi Masyarakat <span class="text-danger">*</span></label>
                <textarea id="potensi_ekonomi" name="potensi_ekonomi" rows="4" class="form-control" required>{{ old('potensi_ekonomi', $profil?->potensi_ekonomi ?? '') }}</textarea>
            </div>
            <div class="col-md-6">
                <label for="potensi_umkm" class="form-label fw-semibold small">Potensi UMKM <span class="text-danger">*</span></label>
                <textarea id="potensi_umkm" name="potensi_umkm" rows="4" class="form-control" required>{{ old('potensi_umkm', $profil?->potensi_umkm ?? '') }}</textarea>
            </div>
            <div class="col-md-6">
                <label for="informasi_geografis" class="form-label fw-semibold small">Informasi Geografis <span class="text-danger">*</span></label>
                <textarea id="informasi_geografis" name="informasi_geografis" rows="4" class="form-control" required>{{ old('informasi_geografis', $profil?->informasi_geografis ?? '') }}</textarea>
            </div>
        </div>

        <hr>
        <h6 class="fw-bold mb-3">Kontak Pengelola &amp; Foto Kawasan (Tampil di Halaman Profil &amp; Footer)</h6>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label for="kontak_pengelola" class="form-label fw-semibold small">Telepon / WhatsApp Pengelola</label>
                <input type="text" id="kontak_pengelola" name="kontak_pengelola" value="{{ old('kontak_pengelola', $profil?->kontak_pengelola ?? '') }}" class="form-control" placeholder="Opsional jika tersedia">
            </div>
            <div class="col-md-4">
                <label for="email_pengelola" class="form-label fw-semibold small">Email Pengelola</label>
                <input type="email" id="email_pengelola" name="email_pengelola" value="{{ old('email_pengelola', $profil?->email_pengelola ?? '') }}" class="form-control" placeholder="Opsional jika tersedia">
            </div>
            <div class="col-md-4">
                <label for="alamat_sekretariat" class="form-label fw-semibold small">Alamat Sekretariat</label>
                <input type="text" id="alamat_sekretariat" name="alamat_sekretariat" value="{{ old('alamat_sekretariat', $profil?->alamat_sekretariat ?? '') }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label for="foto_kawasan" class="form-label fw-semibold small">Foto Kawasan Wisata (JPG, JPEG, PNG, WEBP maks. 2 MB)</label>
                <input type="file" id="foto_kawasan" name="foto_kawasan" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                @if ($profil?->foto_kawasan)
                    <img src="{{ $profil->fotoUrl() }}" alt="Preview" class="rounded border mt-2" style="height: 85px; object-fit: cover;">
                @endif
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('profil') }}" target="_blank" class="btn btn-outline-teal rounded-pill px-4">Lihat Halaman Publik</a>
            <button type="submit" class="btn btn-teal rounded-pill px-4">Simpan Profil Wisata</button>
        </div>
    </form>
</div>
@endsection
