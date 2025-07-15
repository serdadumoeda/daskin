<?php

namespace Database\Seeders;

use App\Models\Rptka;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Faker\Factory as Faker; // Tambahkan ini untuk menggunakan Faker

class RptkaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create(); // Inisialisasi Faker
        $now = Carbon::now();
        $newData = [];

        $currentYear = (int) $now->year;

        for ($i=0; $i < 20; $i++) {
            $tahunData = rand($currentYear - 2, $currentYear);

            $newData[] = [
                'tahun' => $tahunData,
                'bulan' => rand(1, 12),
                'status_pengajuan' => $faker->randomElement(array_keys(Rptka::STATUS_PENGAJUAN_OPTIONS)),
                'jumlah' => rand(1, 100),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if (!empty($newData)) {
            foreach ($newData as $dataRptka) {
                Rptka::create($dataRptka);
            }
            // Baris PersetujuanRptka::insert($data); sebelumnya juga valid namun tidak memicu event model
        }
    }
}
