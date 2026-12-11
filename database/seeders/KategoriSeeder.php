<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            [
                'nama_kategori' => 'Tenda & Shelter',
                'deskripsi'     => 'Perlindungan berkemah seperti tenda dome, flysheet waterproof, dan matras insulasi.',
            ],
            [
                'nama_kategori' => 'Tas & Perlengkapan Bawa',
                'deskripsi'     => 'Tas gunung berkapasitas besar (carrier) dan daypack ergonomis untuk pendakian harian.',
            ],
            [
                'nama_kategori' => 'Alat Masak & Logistik',
                'deskripsi'     => 'Peralatan memasak lapangan, kompor portable, nesting set, serta penerangan outdoor.',
            ],
            [
                'nama_kategori' => 'Alas Kaki & Pakaian Outdoor',
                'deskripsi'     => 'Sepatu trekking tahan air dan jaket pelindung angin untuk segala medan pendakian.',
            ],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }
    }
}
