<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin RimbaGear',
            'email'    => 'admin@rimbagear.com',
            'password' => 'password',
            'role'     => 'admin',
            'no_hp'    => '081234567890',
            'alamat'   => 'Jl. Veteran No. 8, Purwakarta, Jawa Barat',
        ]);

        User::create([
            'name'     => 'Muhammad Erzan Divana Herman',
            'email'    => 'user@rimbagear.com',
            'password' => 'password',
            'role'     => 'pelanggan',
            'no_hp'    => '085712345678',
            'alamat'   => 'Kampus UPI Purwakarta, Jl. Veteran No. 8, Nagri Kaler, Purwakarta',
        ]);
    }
}
