@extends('layouts.admin')

@section('title', 'Kelola Kategori - Admin RimbaGear')
@section('page-title', 'Kelola Kategori Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0">Daftar kategori peralatan camping yang tampil di katalog.</p>
    <a href="{{ route('admin.kategori.create') }}" class="btn btn-rimba">
        <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4" style="width: 60px;">No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Produk</th>
                    <th class="text-end pe-4" style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategoris as $index => $kategori)
                    <tr>
                        <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $kategori->nama_kategori }}</td>
                        <td class="text-muted small">{{ $kategori->deskripsi ?: '-' }}</td>
                        <td>
                            <span class="badge bg-success-subtle text-success">{{ $kategori->produks_count }} produk</span>
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.kategori.edit', $kategori) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini? Produk terkait juga akan terhapus.')">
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
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
