<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KatalogController extends Controller
{
    /**
     * Halaman utama katalog produk dengan Search (GET) & Filter Kategori.
     */
    public function index(Request $request): View
    {
        $search     = $request->query('search');
        $kategoriId = $request->query('kategori_id');

        $produks = Produk::with('kategori')
            ->when($search, function ($query, $search) {
                $query->where('nama_produk', 'like', '%' . $search . '%');
            })
            ->when($kategoriId, function ($query, $kategoriId) {
                $query->where('kategori_id', $kategoriId);
            })
            ->latest()
            ->get();

        $kategoris = Kategori::withCount('produks')->orderBy('id')->get();

        return view('pelanggan.katalog', compact('produks', 'kategoris', 'search', 'kategoriId'));
    }

    /**
     * Halaman detail satu produk.
     */
    public function show(Produk $produk): View
    {
        $produk->load('kategori');

        $produkTerkait = Produk::with('kategori')
            ->where('kategori_id', $produk->kategori_id)
            ->where('id', '!=', $produk->id)
            ->take(3)
            ->get();

        return view('pelanggan.detail', compact('produk', 'produkTerkait'));
    }
}
