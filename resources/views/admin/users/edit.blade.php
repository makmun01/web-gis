@extends('layouts.admin')

@section('title', 'Edit Pengguna — JUMIANG GIS')
@section('page_title', 'Edit Pengguna & Reset Password')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card card-coastal p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-person-gear text-teal me-2"></i>Data Profil &amp; Role Pengguna</h6>
            <form action="{{ route('admin.users.update', $user) }}" method="POST">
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
                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label for="email" class="form-label fw-semibold small">Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                    </div>
                    <div class="col-md-5">
                        <label for="role" class="form-label fw-semibold small">Role <span class="text-danger">*</span></label>
                        <select id="role" name="role" class="form-select" required>
                            @foreach (\App\Models\User::ROLES as $roleKey => $roleLabel)
                                <option value="{{ $roleKey }}" @selected(old('role', $user->role) === $roleKey)>{{ $roleLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-check mb-4">
                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" @checked(old('is_active', $user->is_active))>
                    <label class="form-check-label small fw-semibold" for="is_active">Akun Aktif</label>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Kembali</a>
                    <button type="submit" class="btn btn-teal rounded-pill px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-coastal p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-key-fill text-ocean me-2"></i>Reset Password Pengguna</h6>
            <p class="small text-muted">Gunakan formulir ini untuk mengatur ulang password akun secara terenkripsi.</p>
            <form action="{{ route('admin.users.reset-password', $user) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="new_password" class="form-label fw-semibold small">Password Baru <span class="text-danger">*</span></label>
                    <input type="password" id="new_password" name="new_password" class="form-control" required minlength="8" placeholder="Minimal 8 karakter">
                </div>
                <div class="mb-4">
                    <label for="new_password_confirmation" class="form-label fw-semibold small">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-control" required minlength="8">
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-outline-primary rounded-pill">
                        <i class="bi bi-arrow-repeat me-1"></i> Reset Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
