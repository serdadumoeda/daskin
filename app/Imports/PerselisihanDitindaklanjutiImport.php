<?php

namespace App\Imports;

use App\Models\PerselisihanDitindaklanjuti;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;

class PerselisihanDitindaklanjutiImport implements ToModel, WithHeadingRow, WithValidation, WithCalculatedFormulas
{
    use Importable;

    public function __construct() {}


    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $bulan = $row['bulan'];
        $bulanMap = [
                'januari' => 1, 'jan' => 1, '1' => 1, 'februari' => 2, 'feb' => 2, '2' => 2,
                'maret' => 3, 'mar' => 3, '3' => 3, 'april' => 4, 'apr' => 4, '4' => 4,
                'mei' => 5, '5' => 5, 'juni' => 6, 'jun' => 6, '6' => 6,
                'juli' => 7, 'jul' => 7, '7' => 7, 'agustus' => 8, 'agu' => 8, 'ags' => 8, '8' => 8,
                'september' => 9, 'sep' => 9, '9' => 9, 'oktober' => 10, 'okt' => 10, '10' => 10,
                'november' => 11, 'nov' => 11, '11' => 11, 'desember' => 12, 'des' => 12, '12' => 12,
            ];

        if ($bulan === null) {
            Log::warning("Import PerselisihanDitindaklanjuti: Format bulan '{$row['bulan']}' tidak valid. Baris dilewati: " . json_encode($row));
            return null;
        }
        $jenisPerselisihanMap = [
            'perselisihan hak' => 1,
            'perselisihan kepentingan' => 2,
            'perselisihan phk' => 3,
            'perselisihan sp/pb' => 4
        ];

        return new PerselisihanDitindaklanjuti([
            'tahun'                     => $row['tahun'] ?? date('Y'),
            'bulan'                     => $bulanMap[strtolower($bulan)],
            'provinsi'                  => $row['provinsi'] ?? null,
            'jenis_perselisihan'        => $jenisPerselisihanMap[strtolower($row['jenis_perselisihan'])],
            'jumlah_perselisihan'       => (int)$row['jumlah_perselisihan_bulan_ini'] ?? 0,
            'bipartit'                  => (int)$row['bipartit'] ?? 0,
            'mediasi_pb'                => (int)$row['mediasi_pb'] ?? 0,
            'mediasi_anjuran'           => (int)$row['mediasi_anjuran'] ?? 0,
            'konsiliasi_hi'             => (int)$row['konsiliasi_hi'] ?? 0,
            'arbitrase_hi'              => (int)$row['arbitrase_hi'] ?? 0,
            'hakim_hi'                  => (int)$row['hakim_hi'] ?? 0,
            'jumlah_perselisihan_selesai'=> (int)$row['jumlah_perselisihan_selesai'] ?? 0,
            'sisa_kasus'                => (int)$row['sisa_kasus'] ?? 0,
        ]);
    }

    public function rules(): array
    {
        return [
            '*.tahun' => 'required|integer|digits:4|min:1900|max:' . (date('Y') + 5),
            '*.bulan' => 'required',
            '*.provinsi' => 'required|string|max:255',
            '*.jenis_perselisihan' => 'required|string',
            '*.jumlah_perselisihan_bulan_ini' => 'required|integer|min:0',
            '*.bipartit' => 'required|integer|min:0',
            '*.mediasi_pb' => 'required|integer|min:0',
            '*.mediasi_anjuran' => 'required|integer|min:0',
            '*.konsiliasi_hi' => 'required|integer|min:0',
            '*.arbitrase_hi' => 'required|integer|min:0',
            '*.hakim_hi' => 'required|integer|min:0',
            '*.jumlah_perselisihan_selesai' => 'required|integer|min:0',
            '*.sisa_kasus' => 'required|integer|min:0',
        ];
    }

    public function customValidationMessages()
    {
        return [];
    }

    public function headingRow(): int
    {
        return 1;
    }
}
