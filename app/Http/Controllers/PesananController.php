<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PesananController extends Controller
{
    /**
     * Menampilkan riwayat pesanan milik pelanggan yang sedang login.
     */
    public function index(): View
    {
        $pesanans = Pesanan::with('produk.kategori')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('pelanggan.pesanan', compact('pesanans'));
    }
}
