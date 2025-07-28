<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PerselisihanDitindaklanjuti;
use Illuminate\Support\Carbon;

class PerselisihanDitindaklanjutiSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $newData = []; // Array untuk data baru

        // Daftar contoh provinsi di Indonesia (bisa disesuaikan atau diperluas)
        $daftarProvinsi = [
            "Nangroe Aceh Darusalam",
            "Sumatera Utara",
            "Sumatera Barat",
            "Riau",
            "Kepulauan Riau",
            "Jambi",
            "Sumatera Selatan",
            "Bangka Belitung",
            "Bengkulu",
            "Lampung",
            "DKI Jakarta",
            "Jawa Barat",
            "Banten",
            "Jawa Tengah",
            "D.I Yogyakarta",
            "Jawa Timur",
            "Kalimantan Barat",
            "Kalimantan Timur",
            "Kalimantan Tengah",
            "Kalimantan Selatan",
            "Kalimantan Utara",
            "Sulawesi Utara",
            "Gorontalo",
            "Sulawesi Tengah",
            "Sulawesi Selatan",
            "Sulawesi Barat",
            "Sulawesi Tenggara",
            "Bali",
            "Nusa Tenggara Barat",
            "Nusa Tenggara Timur",
            "Maluku",
            "Maluku Utara",
            "Papua",
            "Papua Barat",
            "PUSAT"
        ];

        $tahunSekarang = (int) $now->year;

        for ($i = 0; $i < count($daftarProvinsi); $i++) {
            $bulan = rand(1, date('n'));

            $newData[] = [
                'tahun' => $tahunSekarang,
                'bulan' => $bulan,
                'provinsi' => $daftarProvinsi[$i],
                'jenis_perselisihan' => rand(1, 4),
                'jumlah_perselisihan' => rand(0, 12),
                'bipartit' => rand(0, 12),
                'mediasi_pb' => rand(0, 12),
                'mediasi_anjuran' => rand(0, 12),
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
