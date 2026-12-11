@extends('layouts.pelanggan')

@section('title', 'Riwayat Pesanan Saya - RimbaGear Outdoor')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0"><i class="bi bi-bag-check text-success me-2"></i>Riwayat Pesanan Saya</h3>
        <small class="text-muted">Daftar seluruh transaksi pembelian Anda di RimbaGear Outdoor.</small>
    </div>
    <a href="{{ route('katalog.index') }}" class="btn btn-rimba btn-sm">
        <i class="bi bi-shop me-1"></i>Belanja Lagi
    </a>
</div>

@if ($pesanans->isEmpty())
    <div class="card border-0 shadow-sm text-center py-5 rounded-4">
        <div class="card-body">
            <i class="bi bi-receipt display-3 text-muted"></i>
            <h5 class="fw-bold mt-3">Belum ada riwayat pesanan</h5>
            <p class="text-muted mb-4">Pesanan Anda akan muncul di sini setelah melakukan checkout.</p>
            <a href="{{ route('katalog.index') }}" class="btn btn-rimba px-4">Mulai Belanja</a>
        </div>
    </div>
@else
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th class="pe-4">Tanggal Transaksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pesanans as $index => $pesanan)
                        <tr>
                            <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if ($pesanan->produk && $pesanan->produk->foto)
                                        <img src="{{ asset('storage/' . $pesanan->produk->foto) }}"
                                             alt="{{ $pesanan->produk->nama_produk }}"
                                             class="rounded-2 border"
                                             style="width: 48px; height: 48px; object-fit: cover;">
                                    @endif
                                    <div>
                                        <div class="fw-semibold">{{ $pesanan->produk->nama_produk ?? 'Produk dihapus' }}</div>
                                        <small class="text-muted">{{ $pesanan->produk->kategori->nama_kategori ?? '-' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $pesanan->jumlah }} unit</td>
                            <td class="fw-bold text-rimba">Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                                    {{ $pesanan->status }}
                                </span>
                            </td>
                            <td class="pe-4 text-muted small">
                                {{ $pesanan->created_at->format('d M Y, H:i') }} WIB
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
