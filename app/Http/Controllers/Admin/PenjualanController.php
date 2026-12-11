<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\View\View;

class PenjualanController extends Controller
{
    /**
     * Menampilkan seluruh daftar transaksi penjualan untuk Admin.
     */
    public function index(): View
    {
        $pesanans = Pesanan::with(['user', 'produk'])
            ->latest()
            ->paginate(15);

        $totalPendapatan = Pesanan::sum('total_bayar');
        $totalItemTerjual = Pesanan::sum('jumlah');

        return view('admin.penjualan.index', compact('pesanans', 'totalPendapatan', 'totalItemTerjual'));
    }
}
