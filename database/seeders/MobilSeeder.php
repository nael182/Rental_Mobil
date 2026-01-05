<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MobilSeeder extends Seeder
{
    public function run(): void
    {
        $mobils = [
            ['nama_mobil' => 'Toyota Avanza', 'plat_nomor' => 'B 1234 ABC', 'harga_per_hari' => 300000, 'status' => 'tersedia'],
            ['nama_mobil' => 'Honda Brio', 'plat_nomor' => 'B 5678 DEF', 'harga_per_hari' => 250000, 'status' => 'tersedia'],
            ['nama_mobil' => 'Suzuki Ertiga', 'plat_nomor' => 'B 9012 GHI', 'harga_per_hari' => 320000, 'status' => 'tersedia'],
        ];

        DB::table('mobil')->insert($mobils);
    }
}
