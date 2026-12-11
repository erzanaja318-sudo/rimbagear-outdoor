<x-guest-layout>
    <h5 class="fw-bold text-center mb-3">Masuk ke Akun Anda</h5>

    @if (session('status'))
        <div class="alert alert-success small">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="contoh@rimbagear.com" required autofocus autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password</label>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Masukkan password" required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                <label class="form-check-label small" for="remember_me">Ingat saya</label>
            </div>
            @if (Route::has('password.request'))
                <a class="small text-decoration-none text-success" href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif
        </div>

        <button type="submit" class="btn btn-rimba w-100 fw-semibold py-2">
            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
        </button>

        <div class="text-center mt-3 small">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-success fw-semibold text-decoration-none">Daftar sekarang</a>
        </div>
        <div class="text-center mt-2">
            <a href="{{ route('katalog.index') }}" class="small text-muted text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Katalog
            </a>
        </div>
    </form>
</x-guest-layout>
