<?php

namespace App\Imports;

use App\Models\Rptka;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Facades\Log;
// Rule tidak digunakan secara eksplisit di sini untuk validasi enum
// use Illuminate\Validation\Rule;

class RptkaImport implements ToModel, WithHeadingRow, WithValidation
{
    private array $statusPengajuanMap;

    public function __construct()
    {
        $this->statusPengajuanMap = array_flip(array_map('strtolower', Rptka::STATUS_PENGAJUAN_OPTIONS));
    }

    // Definisikan getId di sini karena dipanggil dari rules()
    protected function getId($map, $value)
    {
        if (is_numeric($value) && array_key_exists((int)$value, array_flip($map))) return (int)$value;
        return $map[strtolower(trim($value))] ?? null;
    }

    public function model(array $row)
    {
        $bulan = $row['bulan'] ?? null;
        if (!empty($bulan) && !is_numeric($bulan)) {
            $bulan = $this->convertMonthNameToNumber($bulan);
        }
        $statusPengajuanId = $this->getId($this->statusPengajuanMap, $row['statusPengajuan'] ?? '1');

        return new Rptka([
            'tahun'             => $row['tahun'] ?? null,
            'bulan'             => $bulan,
            'status_pengajuan'  => $statusPengajuanId,
            'jumlah'            => $row['jumlah'],
        ]);
    }

    public function rules(): array
    {
        $validateEnum = function ($map, $options, $attributeName) {
            return ['required', function ($attribute, $value, $fail) use ($map, $options, $attributeName) {
                if ($this->getId($map, $value) === null) {
                    $fail("Nilai {$attribute} '{$value}' tidak valid untuk {$attributeName}.");
                }
            }];
        };

        return [
            '*.tahun' => 'required|integer|digits:4',
            '*.bulan' => 'required',
            '*.status_pengajuan' => $validateEnum($this->statusPengajuanMap, Rptka::STATUS_PENGAJUAN_OPTIONS, 'Status Pengajuan'),
            '*.jumlah' => 'required|integer|min:0',
        ];
    }

    public function customValidationMessages()
    {
        return [ /* Pesan kustom jika diperlukan */];
    }

    public function headingRow(): int
    {
        return 1;
    }

    private function convertMonthNameToNumber($monthName): ?int
    {
        $monthName = strtolower(trim($monthName));
        $months = [
            'januari' => 1,
            'jan' => 1,
            '1' => 1,
            'februari' => 2,
            'feb' => 2,
            '2' => 2,
            'maret' => 3,
            'mar' => 3,
            '3' => 3,
            'april' => 4,
            'apr' => 4,
            '4' => 4,
            'mei' => 5,
            '5' => 5,
            'juni' => 6,
            'jun' => 6,
            '6' => 6,
            'juli' => 7,
            'jul' => 7,
            '7' => 7,
            'agustus' => 8,
            'agu' => 8,
            'ags' => 8,
            '8' => 8,
            'september' => 9,
            'sep' => 9,
            '9' => 9,
            'oktober' => 10,
            'okt' => 10,
            '10' => 10,
            'november' => 11,
            'nov' => 11,
            '11' => 11,
            'desember' => 12,
            'des' => 12,
            '12' => 12,
        ];
        return $months[$monthName] ?? (is_numeric($monthName) && $monthName >= 1 && $monthName <= 12 ? (int)$monthName : null);
    }
}
