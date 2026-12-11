<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $tenda     = Kategori::where('nama_kategori', 'Tenda & Shelter')->firstOrFail();
        $tas       = Kategori::where('nama_kategori', 'Tas & Perlengkapan Bawa')->firstOrFail();
        $masak     = Kategori::where('nama_kategori', 'Alat Masak & Logistik')->firstOrFail();
        $pakaian   = Kategori::where('nama_kategori', 'Alas Kaki & Pakaian Outdoor')->firstOrFail();

        $produks = [
            // 1. Tenda & Shelter
            [
                'kategori_id' => $tenda->id,
                'nama_produk' => 'Tenda Dome 4 Orang',
                'harga'       => 650000,
                'stok'        => 12,
                'deskripsi'   => 'Tenda dome double-layer kapasitas 4 orang dengan frame fiberglass kokoh, lapisan anti-air PU 3000mm, dan ventilasi udara optimal untuk berkemah di gunung maupun pantai.',
                'foto'        => 'produk/tenda-dome.jpg',
            ],
            [
                'kategori_id' => $tenda->id,
                'nama_produk' => 'Flysheet Waterproof 3x4m',
                'harga'       => 145000,
                'stok'        => 20,
                'deskripsi'   => 'Flysheet multifungsi ukuran 3x4 meter berbahan polyester ripstop waterproof dengan 19 titik pengikat (loop) yang kuat untuk shelter darurat atau pelindung tenda.',
                'foto'        => 'produk/flysheet.png',
            ],
            [
                'kategori_id' => $tenda->id,
                'nama_produk' => 'Matras Aluminium Foil',
                'harga'       => 65000,
                'stok'        => 30,
                'deskripsi'   => 'Matras camping ringan berlapis aluminium foil dua sisi yang efektif menahan dingin dari tanah, mudah dilipat, dan nyaman sebagai alas tidur di dalam tenda.',
                'foto'        => 'produk/matras-foil.jpg',
            ],

            // 2. Tas & Perlengkapan Bawa
            [
                'kategori_id' => $tas->id,
                'nama_produk' => 'Tas Carrier 60L',
                'harga'       => 580000,
                'stok'        => 10,
                'deskripsi'   => 'Tas carrier kapasitas 60 liter dengan backsystem breathable, rangka aluminium ringan, kompartemen sleeping bag terpisah, serta dilengkapi rain cover.',
                'foto'        => 'produk/carrier-60l.jpg',
            ],
            [
                'kategori_id' => $tas->id,
                'nama_produk' => 'Daypack Hiking 25L',
                'harga'       => 295000,
                'stok'        => 18,
                'deskripsi'   => 'Daypack ringkas 25 liter berbahan nylon cordura water-repellent, ideal untuk tektok pendakian harian, trekking ringan, dan perjalanan luar ruang.',
                'foto'        => 'produk/daypack-25l.jpg',
            ],

            // 3. Alat Masak & Logistik
            [
                'kategori_id' => $masak->id,
                'nama_produk' => 'Kompor Portable Mini',
                'harga'       => 115000,
                'stok'        => 25,
                'deskripsi'   => 'Kompor camping lipat ultra-ringan dengan pemantik elektrik piezo, tungku tahan angin (windproof), dan kompatibel dengan tabung gas kaleng standar.',
                'foto'        => 'produk/kompor-portable.jpg',
            ],
            [
                'kategori_id' => $masak->id,
                'nama_produk' => 'Nesting Cooking Set',
                'harga'       => 185000,
                'stok'        => 16,
                'deskripsi'   => 'Satu set peralatan masak aluminium anodisasi anti-lengket terdiri dari panci, wajan, tutup, dan mangkuk lipat yang hemat tempat saat disimpan di carrier.',
                'foto'        => 'produk/nesting-set.jpg',
            ],
            [
                'kategori_id' => $masak->id,
                'nama_produk' => 'Headlamp LED Rechargeable',
                'harga'       => 125000,
                'stok'        => 22,
                'deskripsi'   => 'Senter kepala LED terang hingga 500 lumens dengan 4 mode pencahayaan, baterai isi ulang USB Type-C, tahan percikan air IPX4, dan strap elastis nyaman.',
                'foto'        => 'produk/headlamp-led.jpg',
            ],

            // 4. Alas Kaki & Pakaian Outdoor
            [
                'kategori_id' => $pakaian->id,
                'nama_produk' => 'Sepatu Gunung Waterproof',
                'harga'       => 540000,
                'stok'        => 14,
                'deskripsi'   => 'Sepatu hiking mid-cut dengan membran tahan air, outsole karet anti-selip berdaya cengkeram tinggi di jalur berlumpur maupun berbatu, serta pelindung ujung kaki.',
                'foto'        => 'produk/sepatu-gunung.jpg',
            ],
            [
                'kategori_id' => $pakaian->id,
                'nama_produk' => 'Jaket Windbreaker Outdoor',
                'harga'       => 320000,
                'stok'        => 15,
                'deskripsi'   => 'Jaket gunung windproof dan water-repellent dengan lapisan dalam breathable mesh, tudung yang dapat disesuaikan, dan saku resleting kedap air.',
                'foto'        => 'produk/jaket-windbreaker.jpg',
            ],
        ];

        foreach ($produks as $produk) {
            Produk::create($produk);
        }
    }
}
