<?php

namespace Database\Seeders;

use App\Models\PemantauanTLBPK;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PemantauanTLBPKSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        $tahunSekarang = (int) $now->year;
        $newData = [];

        for ($i=0; $i < 5; $i++) {
            $newData[] = [
                'tahun' => $tahunSekarang,
                'bulan' => $i+1,
                'sesuai' => rand(0, 2000),
                'belum_sesuai' => rand(0, 2000),
                'belum_ditindaklanjuti' => rand(0, 2000),
                'tptd' => rand(0, 2000)
            ];
        }

        if (!empty($newData)) {
            foreach ($newData as $item) {
                PemantauanTLBPK::create($item);
            }
        }
    }
}
