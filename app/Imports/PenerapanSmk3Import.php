<?php

namespace App\Imports;

use App\Models\PenerapanSmk3;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Facades\Log;

class PenerapanSmk3Import implements ToModel, WithHeadingRow, WithValidation
{
    use Importable;

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Logika untuk mengubah nama bulan atau angka menjadi format angka (1-12)
        $bulanInput = $row['bulan'] ?? null;
        $bulan = null;
        
        if (is_numeric($bulanInput) && $bulanInput >= 1 && $bulanInput <= 12) {
            $bulan = (int)$bulanInput;
        } else if (is_string($bulanInput)) {
            $bulanMap = [
                'januari' => 1, 'jan' => 1,
                'februari' => 2, 'feb' => 2,
                'maret' => 3, 'mar' => 3,
                'april' => 4, 'apr' => 4,
                'mei' => 5,
                'juni' => 6, 'jun' => 6,
                'juli' => 7, 'jul' => 7,
                'agustus' => 8, 'agu' => 8, 'ags' => 8,
                'september' => 9, 'sep' => 9,
                'oktober' => 10, 'okt' => 10,
                'november' => 11, 'nov' => 11,
                'desember' => 12, 'des' => 12,
            ];
            // Mengonversi nama bulan menjadi huruf kecil dan membuang spasi
            $bulan = $bulanMap[strtolower(trim($bulanInput))] ?? null;
        }

        // Jika format bulan tidak dikenali, lewati baris ini dan catat di log
        if ($bulan === null && !empty($bulanInput)) {
            Log::warning("Import PenerapanSMK3: Format bulan '{$row['bulan']}' tidak valid. Baris dilewati: " . json_encode($row));
            return null;
        }

        // Membuat record baru hanya dengan data yang relevan
        return new PenerapanSmk3([
            'tahun'             => $row['tahun'],
            'bulan'             => $bulan,
            'provinsi'          => $row['provinsi'] ?? null,
            'jumlah_perusahaan' => (int)($row['jumlah_perusahaan'] ?? 0),
        ]);
    }

    /**
     * Menentukan aturan validasi untuk setiap kolom.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            // Aturan untuk setiap baris, ditandai dengan '*.nama_kolom'
            '*.tahun' => 'required|integer|digits:4|min:1900|max:' . (date('Y') + 5),
            '*.bulan' => 'required',
            '*.provinsi' => 'required|string|max:255',
            '*.jumlah_perusahaan' => 'required|integer|min:0',
        ];
    }
    
    /**
     * Menentukan bahwa baris pertama (header) di Excel harus digunakan sebagai kunci array.
     *
     * @return int
     */
    public function headingRow(): int
    {
        return 1;
    }
}