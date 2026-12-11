@extends('layouts.pelanggan')

@section('title', $produk->nama_produk . ' - RimbaGear Outdoor')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('katalog.index') }}" class="text-decoration-none text-success">Katalog</a></li>
        <li class="breadcrumb-item active">{{ $produk->nama_produk }}</li>
    </ol>
</nav>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
    <div class="row g-0">
        <div class="col-md-5 bg-light d-flex align-items-center justify-content-center p-3">
            @if ($produk->foto)
                <img src="{{ asset('storage/' . $produk->foto) }}" alt="{{ $produk->nama_produk }}"
                     class="img-fluid rounded-3" style="max-height: 400px; object-fit: cover;">
            @else
                <div class="text-muted py-5 text-center">
                    <i class="bi bi-image display-1"></i>
                    <p class="mt-2">Belum ada foto produk</p>
                </div>
            @endif
        </div>
        <div class="col-md-7">
            <div class="card-body p-4 p-md-5">
                <span class="badge bg-rimba-soft mb-2 px-3 py-2">
                    {{ $produk->kategori->nama_kategori ?? 'Umum' }}
                </span>
                <h2 class="fw-bold mb-2">{{ $produk->nama_produk }}</h2>
                <h3 class="fw-bold text-rimba mb-3">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </h3>

                <div class="mb-3">
                    @if ($produk->stok > 0)
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                            <i class="bi bi-check-circle me-1"></i>Tersedia: {{ $produk->stok }} unit
                        </span>
                    @else
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2">
                            <i class="bi bi-x-circle me-1"></i>Stok Habis
                        </span>
                    @endif
                </div>

                <p class="text-secondary lh-lg mb-4">
                    {{ $produk->deskripsi ?: 'Belum ada deskripsi untuk produk ini.' }}
                </p>

                @if ($produk->stok > 0)
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-rimba px-4 py-2">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk untuk Membeli
                        </a>
                    @else
                        @if (Auth::user()->isPelanggan())
                            <form action="{{ route('keranjang.tambah', $produk) }}" method="POST" class="row g-3 align-items-end">
                                @csrf
                                <div class="col-sm-4">
                                    <label for="jumlah" class="form-label fw-semibold small">Jumlah Beli</label>
                                    <div class="input-group">
                                        <button type="button" class="btn btn-outline-secondary" id="btnMinus">-</button>
                                        <input type="number" id="jumlah" name="jumlah" value="1"
                                               min="1" max="{{ $produk->stok }}"
                                               class="form-control text-center" required>
                                        <button type="button" class="btn btn-outline-secondary" id="btnPlus">+</button>
                                    </div>
                                </div>
                                <div class="col-sm-8">
                                    <button type="submit" class="btn btn-rimba w-100 py-2 fw-semibold">
                                        <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="alert alert-info small mb-0">
                                <i class="bi bi-info-circle me-1"></i>Anda login sebagai Admin. Fitur pembelian hanya tersedia untuk akun Pelanggan.
                            </div>
                        @endif
                    @endguest
                @else
                    <button class="btn btn-secondary px-4 py-2" disabled>Stok Habis</button>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($produkTerkait->isNotEmpty())
    <h5 class="fw-bold mb-3">Produk Sejenis Lainnya</h5>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach ($produkTerkait as $item)
            <div class="col">
                <div class="card h-100 card-produk rounded-4 overflow-hidden bg-white">
                    <div class="produk-img-wrap">
                        @if ($item->foto)
                            <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_produk }}">
                        @endif
                    </div>
                    <div class="card-body">
                        <h6 class="fw-bold mb-1">{{ $item->nama_produk }}</h6>
                        <div class="fw-bold text-rimba mb-2">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                        <a href="{{ route('katalog.show', $item) }}" class="btn btn-outline-rimba btn-sm w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('jumlah');
    const btnMinus = document.getElementById('btnMinus');
    const btnPlus = document.getElementById('btnPlus');
    if (!input || !btnMinus || !btnPlus) return;

    const maxStok = parseInt(input.getAttribute('max'), 10) || 1;
    btnMinus.addEventListener('click', () => {
        const val = parseInt(input.value, 10) || 1;
        if (val > 1) input.value = val - 1;
    });
    btnPlus.addEventListener('click', () => {
        const val = parseInt(input.value, 10) || 1;
        if (val < maxStok) input.value = val + 1;
    });
});
</script>
@endpush
