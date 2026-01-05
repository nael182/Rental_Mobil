<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PesananSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan ada user id=1 dan beberapa mobil (1..3) dari MobilSeeder
        $today = Carbon::today();

        $data = [
            [
                'user_id' => 1,
                'mobil_id' => 1,
                'tanggal_mulai' => $today->toDateString(),
                'tanggal_selesai' => $today->copy()->addDays(2)->toDateString(),
                'total_harga' => 300000 * 3,
                'status' => 'menunggu',
            ],
            [
                'user_id' => 1,
                'mobil_id' => 2,
                'tanggal_mulai' => Carbon::today()->addDays(5)->toDateString(),
                'tanggal_selesai' => Carbon::today()->addDays(7)->toDateString(),
                'total_harga' => 250000 * 3,
                'status' => 'disetujui',
            ],
        ];

        DB::table('pesanan')->insert($data);
    }
}
