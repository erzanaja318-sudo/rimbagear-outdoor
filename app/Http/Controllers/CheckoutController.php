<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /**
     * Memproses checkout dari Session keranjang ke tabel pesanans,
     * memvalidasi stok, mengurangi stok produk (decrement), dan mengosongkan Session.
     */
    public function store(): RedirectResponse
    {
        $keranjang = session()->get('keranjang', []);

        if (empty($keranjang)) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        try {
            DB::transaction(function () use ($keranjang) {
                $itemSiapBeli = [];

                // Tahap 1: Validasi seluruh stok produk dengan lockForUpdate
                foreach ($keranjang as $produkId => $item) {
                    $jumlah = (int) ($item['jumlah'] ?? 0);
                    $produk = Produk::where('id', $produkId)->lockForUpdate()->first();

                    if (! $produk) {
                        throw new \RuntimeException('Salah satu produk di keranjang sudah tidak tersedia.');
                    }

                    if ($jumlah <= 0) {
                        throw new \RuntimeException('Jumlah pembelian untuk "' . $produk->nama_produk . '" tidak valid.');
                    }

                    if ($produk->stok <= 0 || $produk->stok < $jumlah) {
                        throw new \RuntimeException(
                            'Checkout gagal! Stok "' . $produk->nama_produk . '" tidak mencukupi (tersisa ' . $produk->stok . ' unit).'
                        );
                    }

                    $itemSiapBeli[] = [
                        'produk' => $produk,
                        'jumlah' => $jumlah,
                    ];
                }

                // Tahap 2: Simpan ke tabel pesanans & kurangi stok produk
                foreach ($itemSiapBeli as $entry) {
                    /** @var \App\Models\Produk $produk */
                    $produk = $entry['produk'];
                    $jumlah = $entry['jumlah'];

                    Pesanan::create([
                        'user_id'     => Auth::id(),
                        'produk_id'   => $produk->id,
                        'jumlah'      => $jumlah,
                        'total_bayar' => $produk->harga * $jumlah,
                        'status'      => 'Selesai',
                    ]);

                    $produk->decrement('stok', $jumlah);
                }
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('keranjang.index')->with('error', $e->getMessage());
        }

        // Tahap 3: Kosongkan Session keranjang setelah transaksi berhasil
        session()->forget('keranjang');

        return redirect()->route('pesanan.index')
            ->with('success', 'Checkout berhasil! Pesanan Anda telah tercatat dan stok produk diperbarui.');
    }
}
