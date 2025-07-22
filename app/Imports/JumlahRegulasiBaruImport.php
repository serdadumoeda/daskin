<?php

namespace App\Imports;

use App\Http\Controllers\JumlahRegulasiBaruController;
use App\Models\JumlahRegulasiBaru;
use App\Models\SatuanKerja; // Untuk validasi kode_satuan_kerja
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;

class JumlahRegulasiBaruImport implements ToModel, WithHeadingRow, WithValidation, WithCalculatedFormulas
{
    use Importable;

    public function __construct()
    {
    }

    private function getJenisRegulasiOptions()
    {
        return [
            1 => 'Undang-Undang',
            2 => 'Peraturan Pemerintah',
            3 => 'Peraturan Presiden',
            4 => 'Keputusan Presiden',
            5 => 'Instruksi Presiden',
            6 => 'Peraturan Menteri',
            7 => 'Keputusan Menteri',
            8 => 'SE/Instruksi Menteri',
            9 => 'Peraturan/Keputusan Pejabat Eselon I',
            10 => 'Peraturan Terkait',
        ];
    }

    private function getSubstansiOptions()
    {
        return [
            1 => 'Perencanaan dan Pengembangan',
            2 => 'Pelatihan Vokasi dan Produktivitas',
            3 => 'Penempatan Tenaga Kerja dan Perluasan Kesempatan Kerja',
            4 => 'Hubungan Industrial dan Jaminan Sosial',
            5 => 'Pengawasan Ketenagakerjaan dan K3',
            6 => 'Pengawasan Internal',
            7 => 'Kesekretariatan',
            8 => 'Lainnya',
        ];
    }

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $bulanInput = $row['bulan'] ?? null;
        $bulan = null;
        if (is_numeric($bulanInput) && $bulanInput >= 1 && $bulanInput <= 12) {
            $bulan = (int)$bulanInput;
        } else if (is_string($bulanInput)) {
            $bulanMap = [
                'januari' => 1, 'jan' => 1, '1' => 1, 'februari' => 2, 'feb' => 2, '2' => 2,
                'maret' => 3, 'mar' => 3, '3' => 3, 'april' => 4, 'apr' => 4, '4' => 4,
                'mei' => 5, '5' => 5, 'juni' => 6, 'jun' => 6, '6' => 6,
                'juli' => 7, 'jul' => 7, '7' => 7, 'agustus' => 8, 'agu' => 8, 'ags' => 8, '8' => 8,
                'september' => 9, 'sep' => 9, '9' => 9, 'oktober' => 10, 'okt' => 10, '10' => 10,
                'november' => 11, 'nov' => 11, '11' => 11, 'desember' => 12, 'des' => 12, '12' => 12,
            ];
            $bulan = $bulanMap[strtolower(trim($bulanInput))] ?? null;
        }

        if ($bulan === null && !empty($bulanInput)) {
            Log::warning("Import JumlahRegulasiBaru: Format bulan '{$row['bulan']}' tidak valid. Baris dilewati: " . json_encode($row));
            return null;
        }

        $jenisRegulasi = $row['jenis_regulasi'];
        if (!$jenisRegulasi) {
            Log::warning("Import JumlahRegulasiBaru: Jenis Regulasi tidak boleh kosong. Baris dilewati: " . json_encode($row));
            return null;
        } else {
            if (is_string($jenisRegulasi)) {
                if (!in_array($row['jenis_regulasi'], $this->getJenisRegulasiOptions())) {
                    Log::warning("Import JumlahRegulasiBaru: Jenis Regulasi '{$jenisRegulasi}' tidak valid. Baris dilewati: " . json_encode($row));
                    return null;
                }
                $jenisRegulasi = array_search($jenisRegulasi, $this->getJenisRegulasiOptions());
            } else {
                if (!array_key_exists($row['jenis_regulasi'], $this->getJenisRegulasiOptions())) {
                    Log::warning("Import JumlahRegulasiBaru: Jenis Regulasi '{$jenisRegulasi}' tidak valid. Baris dilewati: " . json_encode($row));
                    return null;
                }
            }
        }

        $substansi = $row['substansi'];
        if (!$substansi) {
            Log::warning("Import JumlahRegulasiBaru: Substansi tidak boleh kosong. Baris dilewati: " . json_encode($row));
            return null;
        } else {
            if (is_string($substansi)) {
                if (!in_array($row['substansi'], $this->getSubstansiOptions())) {
                    Log::warning("Import JumlahRegulasiBaru: Substansi '{$substansi}' tidak valid. Baris dilewati: " . json_encode($row));
                    return null;
                }
                $substansi = array_search($substansi, $this->getSubstansiOptions());
            } else {
                if (!array_key_exists($row['substansi'], $this->getSubstansiOptions())) {
                    Log::warning("Import JumlahRegulasiBaru: Substansi '{$substansi}' tidak valid. Baris dilewati: " . json_encode($row));
                    return null;
                }
            }
        }

        $statusMap = [
            "proses" => 0,
            "selesai" => 1
        ];
        $status = $row['status'];
        if (!$status) {
            Log::warning("Import JumlahRegulasiBaru: Substansi tidak boleh kosong. Baris dilewati: " . json_encode($row));
            return null;
        } else {
            if (is_string($status)) {
                $status = $statusMap[strtolower($row['status'])];
            }
        }

        return new JumlahRegulasiBaru([
            'tahun'             => $row['tahun'],
            'bulan'             => $bulan,
            'jenis_regulasi'    => $jenisRegulasi,
            'judul_regulasi'    => $row['judul_regulasi'],
            'status'            => $status,
            'substansi'         => $substansi,
            'keterangan'        => $row['keterangan'],
        ]);
    }

    public function rules(): array
    {
        return [
            '*.tahun' => 'required|integer|digits:4|min:1900|max:' . (date('Y') + 5),
            '*.bulan' => 'required',
            '*.jenis_regulasi' => 'required',
            '*.judul_regulasi' => 'required|string',
            '*.status' => 'required',
            '*.substansi' => 'required',
            '*.keterangan' => 'string',
        ];
    }

    public function customValidationMessages()
    {
        return [
            '*.tahun.required' => 'Kolom tahun wajib diisi.',
            '*.bulan.required' => 'Kolom bulan wajib diisi atau formatnya tidak valid.',
            '*.jenis_regulasi.required' => 'Kolom jenis_regulasi wajib diisi.',
            '*.status.required' => 'Kolom status wajib diisi.',
            '*.judul_regulasi.required' => 'Kolom judul_regulasi wajib diisi.',
            '*.substansi.required' => 'Kolom substansi wajib diisi.',
        ];
    }

    public function headingRow(): int
    {
        return 1;
    }
}
