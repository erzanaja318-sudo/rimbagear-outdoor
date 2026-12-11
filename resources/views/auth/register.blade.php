<x-guest-layout>
    <h5 class="fw-bold text-center mb-3">Daftar Akun Pelanggan</h5>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror"
                   placeholder="Nama lengkap Anda" required autofocus autocomplete="name">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="nama@email.com" required autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="no_hp" class="form-label fw-semibold">Nomor HP <span class="text-muted fw-normal">(Opsional)</span></label>
            <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp') }}"
                   class="form-control @error('no_hp') is-invalid @enderror"
                   placeholder="08xxxxxxxxxx">
            @error('no_hp')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label fw-semibold">Alamat <span class="text-muted fw-normal">(Opsional)</span></label>
            <textarea id="alamat" name="alamat" rows="2"
                      class="form-control @error('alamat') is-invalid @enderror"
                      placeholder="Alamat pengiriman">{{ old('alamat') }}</textarea>
            @error('alamat')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password</label>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Minimal 8 karakter" required autocomplete="new-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   class="form-control" placeholder="Ulangi password" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn-rimba w-100 fw-semibold py-2">
            <i class="bi bi-person-plus me-1"></i>Daftar Akun
        </button>

        <div class="text-center mt-3 small">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-success fw-semibold text-decoration-none">Masuk di sini</a>
        </div>
    </form>
</x-guest-layout>
