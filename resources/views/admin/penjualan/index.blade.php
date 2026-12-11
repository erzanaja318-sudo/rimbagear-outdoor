@extends('layouts.admin')

@section('title', 'Daftar Penjualan - Admin RimbaGear')
@section('page-title', 'Daftar Transaksi Penjualan')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">Total Pendapatan Keseluruhan</div>
                    <div class="fs-4 fw-bold text-success">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                </div>
                <i class="bi bi-cash-coin fs-1 text-success opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">Total Unit Produk Terjual</div>
                    <div class="fs-4 fw-bold text-primary">{{ $totalItemTerjual }} unit</div>
                </div>
                <i class="bi bi-bag-check fs-1 text-primary opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">No</th>
                    <th>Nama Pembeli</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                    <th class="pe-4">Tanggal Transaksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesanans as $index => $pesanan)
                    <tr>
                        <td class="ps-4 text-muted">{{ $pesanans->firstItem() + $index }}</td>
                        <td>
                            <div class="fw-semibold">{{ $pesanan->user->name ?? 'User dihapus' }}</div>
                            <small class="text-muted">{{ $pesanan->user->email ?? '-' }}</small>
                        </td>
                        <td>{{ $pesanan->produk->nama_produk ?? 'Produk dihapus' }}</td>
                        <td>{{ $pesanan->jumlah }} unit</td>
                        <td class="fw-bold text-success">
                            Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}
                        </td>
                        <td>
                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                {{ $pesanan->status }}
                            </span>
                        </td>
                        <td class="pe-4 small text-muted">
                            {{ $pesanan->created_at->format('d M Y, H:i') }} WIB
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            Belum ada transaksi penjualan yang tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($pesanans->hasPages())
        <div class="card-footer bg-white">
            {{ $pesanans->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
