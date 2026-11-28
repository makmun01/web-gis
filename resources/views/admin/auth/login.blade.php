<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — JUMIANG GIS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/jumiang.css') }}" rel="stylesheet">
</head>
<body class="bg-sand d-flex align-items-center min-vh-100 py-4" style="background: linear-gradient(135deg, #f8f4ec 0%, #e0f2fe 55%, #ccfbf1 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-10 col-md-7 col-lg-5">
                <div class="card card-coastal p-4 p-md-5 border-0 shadow-lg">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-4 text-white mb-3 shadow-sm" style="width: 62px; height: 62px; font-size: 1.75rem; background: linear-gradient(135deg, #0369a1, #0f766e);">
                            <i class="bi bi-compass-fill"></i>
                        </div>
                        <div class="fw-bold text-teal small text-uppercase letter-spacing-1">JUMIANG GIS</div>
                        <h1 class="h4 fw-bold mt-1 mb-1">Sistem Informasi Geografis Pantai Jumiang</h1>
                        <p class="text-muted small mb-0">Masuk menggunakan username atau email Anda</p>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success small border-0 d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger small border-0 d-flex align-items-center gap-2">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger small border-0">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.submit') }}" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label for="login" class="form-label fw-semibold small">Username atau Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-teal"><i class="bi bi-person-badge"></i></span>
                                <input type="text" id="login" name="login" value="{{ old('login') }}" class="form-control @error('login') is-invalid @enderror" required autofocus autocomplete="username" placeholder="Masukkan username atau email">
                            </div>
                            @error('login')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold small">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-teal"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password" placeholder="Masukkan password">
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-4">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember" @checked(old('remember'))>
                            <label class="form-check-label small text-muted" for="remember">Pertahankan sesi masuk</label>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-teal py-2 fw-semibold rounded-pill">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                            </button>
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary py-2 rounded-pill small">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda Wisatawan
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
