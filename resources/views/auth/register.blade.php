<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register – Book Catalog</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body class="login-page">

<div class="auth-card">
    <div class="auth-card-header">
        <i class="bi bi-person-plus"></i>
        <h4>Daftar Akun</h4>
        <p>Buat akun baru Book Catalog</p>
    </div>

    <div class="auth-card-body">
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-person" style="color:var(--primary);"></i>
                    </span>
                    <input
                        id="name" type="text" name="name"
                        class="form-control border-start-0 ps-0 @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" required autocomplete="name" autofocus
                        placeholder="Nama Anda"
                    >
                    @error('name')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Alamat Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-envelope" style="color:var(--primary);"></i>
                    </span>
                    <input
                        id="email" type="email" name="email"
                        class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror"
                        value="{{ old('email') }}" required autocomplete="email"
                        placeholder="nama@email.com"
                    >
                    @error('email')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-lock" style="color:var(--primary);"></i>
                    </span>
                    <input
                        id="password" type="password" name="password"
                        class="form-control border-start-0 ps-0 @error('password') is-invalid @enderror"
                        required autocomplete="new-password"
                        placeholder="Min. 8 karakter"
                    >
                    @error('password')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="password-confirm" class="form-label">Konfirmasi Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-shield-lock" style="color:var(--primary);"></i>
                    </span>
                    <input
                        id="password-confirm" type="password" name="password_confirmation"
                        class="form-control border-start-0 ps-0"
                        required autocomplete="new-password"
                        placeholder="Ulangi password"
                    >
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100" style="padding:.7rem; font-size:.95rem;">
                <i class="bi bi-person-check"></i> Daftar Sekarang
            </button>

            <p class="text-center mt-3 mb-0" style="font-size:.875rem; color:var(--text-muted);">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color:var(--primary);">Masuk</a>
            </p>
        </form>
    </div>
</div>

</body>
</html>
