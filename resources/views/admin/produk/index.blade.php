@extends('layouts.admin')

@section('title', 'Kelola Produk - Admin RimbaGear')
@section('page-title', 'Kelola Produk')

@section('content')
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body">
        <form action="{{ route('admin.produk.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="search" value="{{ $search }}" class="form-control"
                       placeholder="Cari berdasarkan nama produk...">
            </div>
            <div class="col-md-3">
                <select name="kategori_id" class="form-select">
                    <option value="">-- Semua Kategori --</option>
                    @foreach ($kategoris as $kat)
                        <option value="{{ $kat->id }}" {{ (string) $kategoriId === (string) $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-outline-success">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
            </div>
            <div class="col-md-2 d-grid">
                <a href="{{ route('admin.produk.create') }}" class="btn btn-rimba">
                    <i class="bi bi-plus-lg me-1"></i>Produk Baru
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th class="text-end pe-4" style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produks as $produk)
                    <tr>
                        <td class="ps-4">
                            @if ($produk->foto)
                                <img src="{{ asset('storage/' . $produk->foto) }}" alt="{{ $produk->nama_produk }}"
                                     class="rounded-2 border" style="width: 56px; height: 56px; object-fit: cover;">
                            @else
                                <div class="rounded-2 bg-light border d-flex align-items-center justify-content-center text-muted"
                                     style="width: 56px; height: 56px;">
                                    <i class="bi bi-image"></i>
                                </div>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $produk->nama_produk }}</td>
                        <td>
                            <span class="badge bg-secondary-subtle text-dark">
                                {{ $produk->kategori->nama_kategori ?? '-' }}
                            </span>
                        </td>
                        <td class="fw-semibold text-success">
                            Rp {{ number_format($produk->harga, 0, ',', '.') }}
                        </td>
                        <td>
                            @if ($produk->stok <= 0)
                                <span class="badge bg-danger">Habis (0)</span>
                            @elseif ($produk->stok <= 5)
                                <span class="badge bg-warning text-dark">{{ $produk->stok }} unit</span>
                            @else
                                <span class="badge bg-success-subtle text-success">{{ $produk->stok }} unit</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('admin.produk.destroy', $produk) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Tidak ada produk yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($produks->hasPages())
        <div class="card-footer bg-white">
            {{ $produks->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
