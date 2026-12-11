<x-guest-layout>
    <h5 class="fw-bold text-center mb-2">Verifikasi Email</h5>
    <p class="small text-muted text-center mb-4">
        Silakan verifikasi alamat email Anda melalui tautan yang telah kami kirimkan.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success small">
            Tautan verifikasi baru telah dikirim ke alamat email Anda.
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center gap-2">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-rimba btn-sm">Kirim Ulang Email</button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-secondary btn-sm">Logout</button>
        </form>
    </div>
</x-guest-layout>
