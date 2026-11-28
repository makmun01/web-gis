@extends('layouts.admin')

@section('title', 'Tambah Pengguna — JUMIANG GIS')
@section('page_title', 'Tambah Pengguna Baru')

@section('content')
<div class="card card-coastal p-4" style="max-width: 720px;">
    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div class="row g-3 mb-3">
            <div class="col-md-7">
                <label for="name" class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required>
            </div>
            <div class="col-md-5">
                <label for="username" class="form-label fw-semibold small">Username <span class="text-danger">*</span></label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" class="form-control" required placeholder="huruf_angka_strip">
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-7">
                <label for="email" class="form-label fw-semibold small">Email <span class="text-danger">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>
            <div class="col-md-5">
                <label for="role" class="form-label fw-semibold small">Role <span class="text-danger">*</span></label>
                <select id="role" name="role" class="form-select" required>
                    @foreach (\App\Models\User::ROLES as $roleKey => $roleLabel)
                        <option value="{{ $roleKey }}" @selected(old('role', 'pengelola') === $roleKey)>{{ $roleLabel }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="password" class="form-label fw-semibold small">Password <span class="text-danger">*</span></label>
                <input type="password" id="password" name="password" class="form-control" required minlength="8">
            </div>
            <div class="col-md-6">
                <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Password <span class="text-danger">*</span></label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required minlength="8">
            </div>
        </div>
        <div class="form-check mb-4">
            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" @checked(old('is_active', true))>
            <label class="form-check-label small fw-semibold" for="is_active">Akun Aktif</label>
        </div>
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-teal rounded-pill px-4">Simpan Pengguna</button>
        </div>
    </form>
</div>
@endsection
