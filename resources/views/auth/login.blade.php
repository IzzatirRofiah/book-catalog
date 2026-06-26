<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Book Catalog</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body class="login-page">

<div class="auth-card">
    <div class="auth-card-header">
        <i class="bi bi-book-half"></i>
        <h4>Book Catalog</h4>
        <p>Masuk ke akun Anda</p>
    </div>

    <div class="auth-card-body">
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Alamat Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-envelope" style="color:var(--primary);"></i>
                    </span>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                        required autocomplete="email" autofocus
                        placeholder="nama@email.com"
                    >
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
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
                        id="password"
                        type="password"
                        name="password"
                        class="form-control border-start-0 ps-0 @error('password') is-invalid @enderror"
                        required autocomplete="current-password"
                        placeholder="••••••••"
                    >
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="remember"
                        id="remember"
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    <label class="form-check-label" for="remember" style="color:var(--text-muted); font-size:.875rem;">
                        Ingat saya
                    </label>
                </div>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="text-decoration-none fw-semibold"
                       style="font-size:.85rem; color:var(--primary);">
                        Lupa password?
                    </a>
                @endif
            </div>

            <button
                type="submit"
                class="btn btn-primary w-100 d-flex justify-content-center align-items-center gap-2"
                style="padding: .65rem;"
            >
                <i class="bi bi-box-arrow-in-right"></i>
                <span>Masuk</span>
            </button>
        </form>
    </div>
</div>

</body>
</html>
