@extends('layouts.pelanggan')

@section('title', 'Keranjang Belanja - RimbaGear Outdoor')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0"><i class="bi bi-cart3 text-success me-2"></i>Keranjang Belanja</h3>
        <small class="text-muted">Disimpan otomatis pada Laravel Session Anda.</small>
    </div>
    <a href="{{ route('katalog.index') }}" class="btn btn-outline-rimba btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Lanjut Belanja
    </a>
</div>

@if (empty($items))
    <div class="card border-0 shadow-sm text-center py-5 rounded-4">
        <div class="card-body">
            <i class="bi bi-cart-x display-3 text-muted"></i>
            <h5 class="fw-bold mt-3">Keranjang belanja masih kosong</h5>
            <p class="text-muted mb-4">Yuk, pilih peralatan camping terbaik di katalog RimbaGear Outdoor!</p>
            <a href="{{ route('katalog.index') }}" class="btn btn-rimba px-4">Lihat Katalog Produk</a>
        </div>
    </div>
@else
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Produk</th>
                                <th>Harga</th>
                                <th style="width: 170px;">Jumlah</th>
                                <th>Subtotal</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                @php $produk = $item['produk']; @endphp
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            @if ($produk->foto)
                                                <img src="{{ asset('storage/' . $produk->foto) }}"
                                                     alt="{{ $produk->nama_produk }}"
                                                     class="rounded-3 border"
                                                     style="width: 60px; height: 60px; object-fit: cover;">
                                            @endif
                                            <div>
                                                <div class="fw-bold">{{ $produk->nama_produk }}</div>
                                                <small class="text-muted">Stok tersedia: {{ $produk->stok }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                                    <td>
                                        <form action="{{ route('keranjang.ubah', $produk) }}" method="POST" class="d-flex gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="jumlah" value="{{ $item['jumlah'] }}"
                                                   min="1" max="{{ $produk->stok }}"
                                                   class="form-control form-control-sm text-center" style="width: 70px;">
                                            <button type="submit" class="btn btn-outline-success btn-sm" title="Perbarui jumlah">
                                                <i class="bi bi-arrow-repeat"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="fw-semibold text-rimba">
                                        Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                    </td>
                                    <td class="text-end pe-4">
                                        <form action="{{ route('keranjang.hapus', $produk) }}" method="POST"
                                              onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Ringkasan Belanja</h5>
                    <div class="d-flex justify-content-between mb-2 text-muted">
                        <span>Total Item</span>
                        <span>{{ collect($items)->sum('jumlah') }} unit</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold">Total Bayar</span>
                        <span class="fs-4 fw-bold text-rimba">
                            Rp {{ number_format($grandTotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <form action="{{ route('checkout.store') }}" method="POST"
                          onsubmit="return confirm('Proses checkout sekarang? Stok produk akan otomatis dikurangi.')">
                        @csrf
                        <button type="submit" class="btn btn-rimba w-100 py-2 fw-semibold">
                            <i class="bi bi-bag-check-fill me-2"></i>Checkout Sekarang
                        </button>
                    </form>
                    <p class="small text-muted text-center mt-3 mb-0">
                        <i class="bi bi-shield-check me-1"></i>Stok dicek otomatis saat checkout diproses.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
