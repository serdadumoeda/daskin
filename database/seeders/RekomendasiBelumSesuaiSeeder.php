<?php

namespace Database\Seeders;

use App\Models\RekomendasiBelumSesuai;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class RekomendasiBelumSesuaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        for ($i=1; $i <= 9; $i++) {
            RekomendasiBelumSesuai::create([
                'tahun' => (int) $now->year,
                'bulan' => 6,
                'unit_eselon_i' => $i,
                'jumlah_rekomendasi_belum_sesuai' => rand(0, 500)
            ]);
        }
    }
}
