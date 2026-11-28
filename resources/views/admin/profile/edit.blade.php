@extends('layouts.admin')

@section('title', 'Profil Saya — JUMIANG GIS')
@section('page_title', 'Profil Saya')

@section('content')
<div class="card card-coastal p-4" style="max-width: 720px;">
    <div class="d-flex align-items-center gap-3 pb-3 mb-4 border-bottom">
        <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-teal text-white fw-bold fs-4" style="width: 56px; height: 56px;">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </span>
        <div>
            <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
            <span class="badge {{ $user->isAdmin() ? 'bg-teal' : 'bg-primary' }} rounded-pill">{{ $user->roleLabel() }}</span>
        </div>
    </div>

    <form action="{{ route('admin.profile.update') }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3 mb-3">
            <div class="col-md-7">
                <label for="name" class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
            </div>
            <div class="col-md-5">
                <label for="username" class="form-label fw-semibold small">Username <span class="text-danger">*</span></label>
                <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" class="form-control" required>
            </div>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold small">Email <span class="text-danger">*</span></label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="password" class="form-label fw-semibold small">Password Baru (Opsional)</label>
                <input type="password" id="password" name="password" class="form-control" minlength="8" placeholder="Kosongkan jika tidak diubah">
            </div>
            <div class="col-md-6">
                <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" minlength="8">
            </div>
        </div>
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4">Kembali</a>
            <button type="submit" class="btn btn-teal rounded-pill px-4">Simpan Profil</button>
        </div>
    </form>
</div>
@endsection
