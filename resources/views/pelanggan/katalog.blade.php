@extends('layouts.pelanggan')

@section('title', 'Katalog Produk - RimbaGear Outdoor')

@section('content')
{{-- Hero Banner --}}
<div class="hero-rimba rounded-4 p-4 p-md-5 mb-4 shadow-sm">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="badge bg-warning text-dark fw-semibold mb-2 px-3 py-2">
                <i class="bi bi-compass me-1"></i>Siap Menjelajah Alam Nusantara
            </span>
            <h1 class="fw-bold display-6 mb-2">Perlengkapan Camping &amp; Outdoor Berkualitas</h1>
            <p class="mb-0 opacity-75">
                Temukan tenda, carrier, alat masak lapangan, hingga sepatu gunung pilihan untuk menemani setiap pendakian Anda.
            </p>
        </div>
        <div class="col-lg-4">
            <form action="{{ route('katalog.index') }}" method="GET" class="bg-white p-2 rounded-3 shadow-sm">
                @if ($kategoriId)
                    <input type="hidden" name="kategori_id" value="{{ $kategoriId }}">
                @endif
                <div class="input-group">
                    <input type="text" name="search" value="{{ $search }}" class="form-control border-0"
                           placeholder="Cari tenda, carrier, kompor...">
                    <button class="btn btn-rimba rounded-2 px-3" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Filter 4 Kategori --}}
<div class="d-flex flex-wrap align-items-center gap-2 mb-4">
    <a href="{{ route('katalog.index', array_filter(['search' => $search])) }}"
       class="btn btn-sm rounded-pill px-3 {{ empty($kategoriId) ? 'btn-rimba' : 'btn-outline-secondary' }}">
        Semua Kategori
    </a>
    @foreach ($kategoris as $kat)
        <a href="{{ route('katalog.index', array_filter(['kategori_id' => $kat->id, 'search' => $search])) }}"
           class="btn btn-sm rounded-pill px-3 {{ (string) $kategoriId === (string) $kat->id ? 'btn-rimba' : 'btn-outline-secondary' }}">
            {{ $kat->nama_kategori }}
            <span class="badge bg-light text-dark ms-1">{{ $kat->produks_count }}</span>
        </a>
    @endforeach

    @if ($search || $kategoriId)
        <a href="{{ route('katalog.index') }}" class="btn btn-sm btn-link text-danger text-decoration-none ms-auto">
            <i class="bi bi-x-circle me-1"></i>Reset Filter
        </a>
    @endif
</div>

{{-- Grid Produk --}}
@if ($produks->isEmpty())
    <div class="card border-0 shadow-sm text-center py-5">
        <div class="card-body">
            <i class="bi bi-search display-4 text-muted"></i>
            <h5 class="mt-3 fw-bold">Produk tidak ditemukan</h5>
            <p class="text-muted mb-3">Coba kata kunci lain atau pilih kategori yang berbeda.</p>
            <a href="{{ route('katalog.index') }}" class="btn btn-rimba btn-sm px-4">Lihat Semua Produk</a>
        </div>
    </div>
@else
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
        @foreach ($produks as $produk)
            <div class="col">
                <div class="card h-100 card-produk rounded-4 overflow-hidden bg-white">
                    <div class="produk-img-wrap position-relative">
                        @if ($produk->foto)
                            <img src="{{ asset('storage/' . $produk->foto) }}" alt="{{ $produk->nama_produk }}">
                        @else
                            <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                                <i class="bi bi-image fs-1"></i>
                            </div>
                        @endif

                        <span class="position-absolute top-0 start-0 m-2 badge bg-rimba-soft">
                            {{ $produk->kategori->nama_kategori ?? 'Umum' }}
                        </span>

                        @if ($produk->stok <= 0)
                            <span class="position-absolute top-0 end-0 m-2 badge bg-danger">Stok Habis</span>
                        @elseif ($produk->stok <= 5)
                            <span class="position-absolute top-0 end-0 m-2 badge bg-warning text-dark">Sisa {{ $produk->stok }}</span>
                        @endif
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title fw-bold mb-1">
                            <a href="{{ route('katalog.show', $produk) }}" class="text-decoration-none text-dark">
                                {{ $produk->nama_produk }}
                            </a>
                        </h6>
                        <p class="text-muted small mb-2">
                            Stok: <strong class="{{ $produk->stok > 0 ? 'text-success' : 'text-danger' }}">{{ $produk->stok }} unit</strong>
                        </p>
                        <div class="fs-5 fw-bold text-rimba mb-3">
                            Rp {{ number_format($produk->harga, 0, ',', '.') }}
                        </div>

                        <div class="mt-auto d-grid gap-2">
                            <a href="{{ route('katalog.show', $produk) }}" class="btn btn-outline-rimba btn-sm">
                                <i class="bi bi-eye me-1"></i>Detail Produk
                            </a>
                            @if ($produk->stok > 0)
                                @guest
                                    <a href="{{ route('login') }}" class="btn btn-rimba btn-sm">
                                        <i class="bi bi-cart-plus me-1"></i>Masuk untuk Beli
                                    </a>
                                @else
                                    @if (Auth::user()->isPelanggan())
                                        <form action="{{ route('keranjang.tambah', $produk) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="jumlah" value="1">
                                            <button type="submit" class="btn btn-rimba btn-sm w-100">
                                                <i class="bi bi-cart-plus me-1"></i>Tambah ke Keranjang
                                            </button>
                                        </form>
                                    @endif
                                @endguest
                            @else
                                <button class="btn btn-secondary btn-sm" disabled>Stok Habis</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
