<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PenjualanController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// =========================================================================
// POV PELANGGAN (Publik: Katalog & Detail Produk)
// =========================================================================
Route::get('/', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/produk/{produk}', [KatalogController::class, 'show'])->name('katalog.show');

// =========================================================================
// PENGARAH OTOMATIS SETELAH LOGIN / REGISTER
// =========================================================================
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('katalog.index');
})->middleware('auth')->name('dashboard');

// =========================================================================
// PROFIL PENGGUNA (Admin & Pelanggan yang sudah login)
// =========================================================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =========================================================================
// POV PELANGGAN (Wajib login & role pelanggan: Keranjang, Checkout, Pesanan)
// =========================================================================
Route::middleware(['auth', 'cek.peran:pelanggan'])->group(function () {
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang/tambah/{produk}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
    Route::patch('/keranjang/ubah/{produk}', [KeranjangController::class, 'ubah'])->name('keranjang.ubah');
    Route::delete('/keranjang/hapus/{produk}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');

    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/pesanan-saya', [PesananController::class, 'index'])->name('pesanan.index');
});

// =========================================================================
// POV ADMIN (Wajib login & role admin)
// =========================================================================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'cek.peran:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kategori', KategoriController::class)->except(['show']);
    Route::resource('produk', ProdukController::class)->except(['show']);

    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
});

require __DIR__.'/auth.php';
