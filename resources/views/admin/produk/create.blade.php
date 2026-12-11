@extends('layouts.admin')

@section('title', 'Tambah Produk - Admin RimbaGear')
@section('page-title', 'Tambah Produk Baru')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nama_produk" class="form-label fw-semibold">Nama Produk</label>
                            <input type="text" id="nama_produk" name="nama_produk" value="{{ old('nama_produk') }}"
                                   class="form-control @error('nama_produk') is-invalid @enderror" required>
                            @error('nama_produk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="kategori_id" class="form-label fw-semibold">Kategori</label>
                            <select id="kategori_id" name="kategori_id"
                                    class="form-select @error('kategori_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($kategoris as $kat)
                                    <option value="{{ $kat->id }}" {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>
                                        {{ $kat->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
                            <input type="number" id="harga" name="harga" value="{{ old('harga') }}" min="0"
                                   class="form-control @error('harga') is-invalid @enderror" required>
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="stok" class="form-label fw-semibold">Stok</label>
                            <input type="number" id="stok" name="stok" value="{{ old('stok', 10) }}" min="0"
                                   class="form-control @error('stok') is-invalid @enderror" required>
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="deskripsi" class="form-label fw-semibold">Deskripsi Produk</label>
                            <textarea id="deskripsi" name="deskripsi" rows="4"
                                      class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="foto" class="form-label fw-semibold">Foto Produk (JPG/PNG, maks 2 MB)</label>
                            <input type="file" id="foto" name="foto" accept="image/*"
                                   class="form-control @error('foto') is-invalid @enderror">
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <img id="previewFoto" src="#" alt="Preview" class="img-thumbnail mt-2 d-none" style="max-height: 160px;">
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-rimba px-4">
                            <i class="bi bi-save me-1"></i>Simpan Produk
                        </button>
                        <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('foto')?.addEventListener('change', function (e) {
    const file = e.target.files[0];
    const preview = document.getElementById('previewFoto');
    if (file && preview) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
    }
});
</script>
@endpush
