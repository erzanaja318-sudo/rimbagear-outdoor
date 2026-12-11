@extends('layouts.admin')

@section('title', 'Dashboard Admin - RimbaGear Outdoor')
@section('page-title', 'Dashboard Ringkasan Toko')

@section('content')
{{-- 4 Kartu KPI --}}
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-primary-subtle text-primary p-3">
                    <i class="bi bi-tags-fill fs-3"></i>
                </div>
                <div>
                    <div class="small text-muted">Total Kategori</div>
                    <div class="fs-3 fw-bold">{{ $totalKategori }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-success-subtle text-success p-3">
                    <i class="bi bi-box-seam-fill fs-3"></i>
                </div>
                <div>
                    <div class="small text-muted">Total Produk</div>
                    <div class="fs-3 fw-bold">{{ $totalProduk }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-warning-subtle text-warning p-3">
                    <i class="bi bi-receipt-cutoff fs-3"></i>
                </div>
                <div>
                    <div class="small text-muted">Pesanan Masuk</div>
                    <div class="fs-3 fw-bold">{{ $totalPesanan }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-info-subtle text-info p-3">
                    <i class="bi bi-cash-stack fs-3"></i>
                </div>
                <div>
                    <div class="small text-muted">Total Pendapatan</div>
                    <div class="fs-5 fw-bold text-success">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Pesanan Terbaru --}}
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2 text-success"></i>5 Pesanan Terbaru</h6>
                <a href="{{ route('admin.penjualan.index') }}" class="btn btn-sm btn-outline-success">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Pembeli</th>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pesananTerbaru as $p)
                            <tr>
                                <td class="fw-semibold">{{ $p->user->name ?? '-' }}</td>
                                <td>{{ $p->produk->nama_produk ?? '-' }}</td>
                                <td>{{ $p->jumlah }}</td>
                                <td class="fw-bold text-success">Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada transaksi masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Stok Menipis --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-exclamation-circle me-2 text-danger"></i>Produk Stok Menipis (&le; 5)</h6>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-outline-secondary">Kelola</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th class="text-end">Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($produkStokMenipis as $item)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $item->nama_produk }}</div>
                                    <small class="text-muted">{{ $item->kategori->nama_kategori ?? '-' }}</small>
                                </td>
                                <td class="text-end">
                                    <span class="badge {{ $item->stok == 0 ? 'bg-danger' : 'bg-warning text-dark' }}">
                                        {{ $item->stok }} unit
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted py-4">Semua stok produk dalam kondisi aman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
