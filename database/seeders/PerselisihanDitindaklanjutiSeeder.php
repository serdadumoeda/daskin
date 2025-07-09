<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PerselisihanDitindaklanjuti;
use Illuminate\Support\Carbon;
use Faker\Factory as Faker; // Tambahkan ini

class PerselisihanDitindaklanjutiSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID'); // Inisialisasi Faker
        $now = Carbon::now();
        $newData = []; // Array untuk data baru

        // Daftar contoh provinsi di Indonesia (bisa disesuaikan atau diperluas)
        $daftarProvinsi = [
            'Aceh', 'Sumatera Utara', 'Sumatera Barat', 'Riau', 'Jambi', 'Sumatera Selatan',
            'Bengkulu', 'Lampung', 'Kepulauan Bangka Belitung', 'Kepulauan Riau',
            'DKI Jakarta', 'Jawa Barat', 'Jawa Tengah', 'DI Yogyakarta', 'Jawa Timur', 'Banten',
            'Bali', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur',
            'Kalimantan Barat', 'Kalimantan Tengah', 'Kalimantan Selatan', 'Kalimantan Timur', 'Kalimantan Utara',
            'Sulawesi Utara', 'Sulawesi Tengah', 'Sulawesi Selatan', 'Sulawesi Tenggara', 'Gorontalo', 'Sulawesi Barat',
            'Maluku', 'Maluku Utara', 'Papua Barat', 'Papua'
        ];

        $tahunSekarang = (int) $now->year;

        for ($i = 0; $i < 20; $i++) {
            $tahun = rand($tahunSekarang - 2, $tahunSekarang); // Data untuk 3 tahun terakhir
            $bulan = rand(1, 12);

            $newData[] = [
                'tahun' => $tahun,
                'bulan' => $bulan,
                'provinsi' => $faker->randomElement($daftarProvinsi),
                'jumlah_perselisihan' => rand(0, 12),
                'bipartit' => rand(0, 12),
                'mediasi' => rand(0, 12),
                'konsiliasi_hi' => rand(0, 12),
                'arbitrase_hi' => rand(0, 12),
                'hakim_hi' => rand(0, 12),
                'jumlah_perselisihan_selesai' => rand(0, 12),
                'sisa_kasus' => rand(0, 12),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // Hapus data contoh statis yang ada sebelumnya
        // Loop $newData untuk insert menggunakan create()
        if (!empty($newData)) {
            foreach ($newData as $item) {
                PerselisihanDitindaklanjuti::create($item);
            }
            // Alternatif: PerselisihanDitindaklanjuti::insert($newData); untuk bulk insert
            // namun tidak memicu event/mutator model.
        }
    }
}
