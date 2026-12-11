<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KeranjangController extends Controller
{
    /**
     * Menampilkan isi keranjang belanja dari Laravel Session.
     */
    public function index(): View
    {
        $sessionKeranjang = session()->get('keranjang', []);
        $items = [];
        $grandTotal = 0;

        if (! empty($sessionKeranjang)) {
            $produks = Produk::with('kategori')
                ->whereIn('id', array_keys($sessionKeranjang))
                ->get()
                ->keyBy('id');

            foreach ($sessionKeranjang as $produkId => $data) {
                if (isset($produks[$produkId])) {
                    $produk   = $produks[$produkId];
                    $jumlah   = (int) ($data['jumlah'] ?? 1);
                    $subtotal = $produk->harga * $jumlah;
                    $grandTotal += $subtotal;

                    $items[] = [
                        'produk'   => $produk,
                        'jumlah'   => $jumlah,
                        'subtotal' => $subtotal,
                    ];
                }
            }
        }

        return view('pelanggan.keranjang', compact('items', 'grandTotal'));
    }

    /**
     * Menambahkan produk ke dalam Session keranjang.
     */
    public function tambah(Request $request, Produk $produk): RedirectResponse
    {
        $validated = $request->validate([
            'jumlah' => ['nullable', 'integer', 'min:1'],
        ]);

        $jumlahTambah = (int) ($validated['jumlah'] ?? 1);

        if ($produk->stok <= 0) {
            return back()->with('error', 'Maaf, stok "' . $produk->nama_produk . '" sedang habis.');
        }

        $keranjang = session()->get('keranjang', []);
        $jumlahSaatIni = isset($keranjang[$produk->id]) ? (int) $keranjang[$produk->id]['jumlah'] : 0;
        $jumlahBaru = $jumlahSaatIni + $jumlahTambah;

        if ($jumlahBaru > $produk->stok) {
            return back()->with(
                'error',
                'Jumlah melebihi stok tersedia. Stok "' . $produk->nama_produk . '" tersisa ' . $produk->stok . ' unit.'
            );
        }

        $keranjang[$produk->id] = [
            'produk_id'   => $produk->id,
            'nama_produk' => $produk->nama_produk,
            'harga'       => $produk->harga,
            'foto'        => $produk->foto,
            'jumlah'      => $jumlahBaru,
        ];

        session()->put('keranjang', $keranjang);

        return redirect()->route('keranjang.index')
            ->with('success', '"' . $produk->nama_produk . '" berhasil ditambahkan ke keranjang.');
    }

    /**
     * Mengubah jumlah item di dalam Session keranjang.
     */
    public function ubah(Request $request, Produk $produk): RedirectResponse
    {
        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $jumlahBaru = (int) $validated['jumlah'];

        if ($jumlahBaru > $produk->stok) {
            return back()->with(
                'error',
                'Stok "' . $produk->nama_produk . '" hanya tersisa ' . $produk->stok . ' unit.'
            );
        }

        $keranjang = session()->get('keranjang', []);

        if (isset($keranjang[$produk->id])) {
            $keranjang[$produk->id]['jumlah'] = $jumlahBaru;
            session()->put('keranjang', $keranjang);
        }

        return redirect()->route('keranjang.index')
            ->with('success', 'Jumlah "' . $produk->nama_produk . '" berhasil diperbarui.');
    }

    /**
     * Menghapus satu item dari Session keranjang.
     */
    public function hapus(Produk $produk): RedirectResponse
    {
        $keranjang = session()->get('keranjang', []);

        if (isset($keranjang[$produk->id])) {
            unset($keranjang[$produk->id]);
            session()->put('keranjang', $keranjang);
        }

        return redirect()->route('keranjang.index')
            ->with('success', 'Item berhasil dihapus dari keranjang.');
    }
}
