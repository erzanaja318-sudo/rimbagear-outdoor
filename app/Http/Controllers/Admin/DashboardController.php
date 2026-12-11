<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan ringkasan metrik dan aktivitas toko untuk Admin.
     */
    public function index(): View
    {
        $totalKategori   = Kategori::count();
        $totalProduk     = Produk::count();
        $totalPesanan    = Pesanan::count();
        $totalPendapatan = Pesanan::sum('total_bayar');

        $produkStokMenipis = Produk::with('kategori')
            ->where('stok', '<=', 5)
            ->orderBy('stok', 'asc')
            ->take(5)
            ->get();

        $pesananTerbaru = Pesanan::with(['user', 'produk'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalKategori',
            'totalProduk',
            'totalPesanan',
            'totalPendapatan',
            'produkStokMenipis',
            'pesananTerbaru'
        ));
    }
}
