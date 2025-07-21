<?php

namespace App\Imports;

use App\Models\ProgressTemuanInternal; // Model yang benar
use App\Models\UnitKerjaEselonI;
use App\Models\SatuanKerja;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;

class ProgressTemuanInternalImport implements ToModel, WithHeadingRow, WithValidation, WithMultipleSheets, WithCalculatedFormulas
{
    use Importable;

    private $unitKerjaEselonIKodes;

    public function __construct()
    {
        // Mengambil kode yang valid untuk validasi 'exists' secara manual
        $this->unitKerjaEselonIKodes = UnitKerjaEselonI::pluck('kode_uke1')->toArray();
    }

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */

    //Make import by first sheet
    public function sheets(): array
    {
        return [
            0 => new ProgressTemuanInternalImport(), // 0 = first sheet
        ];
    }

    public function model(array $row)
    {

        $rekomendasiAdministratif = (int)($row['rekomendasi_administratif_jumlah'] ?? 0);
        $rekomendasiKeuangan = (int)($row['rekomendasi_keuangan_jumlah'] ?? 0);
        $nilaiKeuangan = (int)($row['nilai_keuangan_rp'] ?? 0);
        $rekomendasiAdministratifTL = (int)($row['rekomendasi_administratif_yang_ditindaklanjuti_jumlah'] ?? 0);
        $rekomendasiKeuanganTL = (int)($row['rekomendasi_keuangan_yang_ditindaklanjuti_jumlah'] ?? 0);
        $nilaiKeuanganTL = (int)($row['nilai_keuangan_yang_ditindaklanjuti_rp'] ?? 0);

        $persentaseRekomendasiAdministratifTL = $rekomendasiAdministratifTL ? round($rekomendasiAdministratifTL / $rekomendasiAdministratif, 2) : 0;
        $persentaseRekomendasiKeuanganTL = $rekomendasiKeuanganTL ? round($rekomendasiKeuanganTL / $rekomendasiKeuangan, 2) : 0;
        $persentaseNilaiKeuanganTL = $nilaiKeuanganTL ? round($nilaiKeuanganTL / $nilaiKeuangan, 2) : 0;

        // Konversi bulan dari nama (jika di Excel berupa nama) atau pastikan angka 1-12
        $bulan = $row['bulan'];
        if (!is_numeric($bulan) || $bulan < 1 || $bulan > 12) {
            // Coba konversi nama bulan ke angka, contoh sederhana:
            $bulanMap = [
                'januari' => 1, 'februari' => 2, 'maret' => 3, 'april' => 4,
                'mei' => 5, 'juni' => 6, 'juli' => 7, 'agustus' => 8,
                'september' => 9, 'oktober' => 10, 'november' => 11, 'desember' => 12,
            ];
            $bulan = $bulanMap[strtolower(trim($bulan))] ?? null;
            if ($bulan === null) {
                 Log::warning("Import ProgressTemuanBPM: Format bulan '{$row['bulan']}' tidak valid. Baris dilewati: " . json_encode($row));
                return null;
            }
        }

        $unitKerjaMap = [
            "Sekretariat Jenderal" => "UKE1-001",
            "Direktorat Jenderal Pembinaan Pelatihan Vokasi dan Produktivitas" => "UKE1-002",
            "Direktorat Jenderal Pembinaan Penempatan Tenaga Kerja dan Perluasan Kesempatan Kerja" => "UKE1-003",
            "Direktorat Jenderal Pembinaan Hubungan Industrial dan Jaminan Sosial Tenaga Kerja" => "UKE1-004",
            "Direktorat Jenderal Pembinaan Pengawasan Ketenagakerjaan dan Keselamatan dan Kesehatan Kerja" => "UKE1-005",
            "Badan Perencanaan dan Pengembangan Ketenagakerjaan" => "UKE1-006",
            "Inspektorat Jenderal" => "UKE1-007",
            "Staf Ahli Bidang Ekonomi Ketenagakerjaan" => "UKE1-008",
            "Staf Ahli Bidang Hubungan Internasional" => "UKE1-009",
            "Staf Ahli Bidang Hubungan Antar Lembaga" => "UKE1-010",
            "Staf Ahli Bidang Sosial, Politik, dan Kebijakan Publik" => "UKE1-011",
        ];
        $unitKerja = $unitKerjaMap[$row['unit_kerja']] ?? null;
        if ($unitKerja === null) {
            Log::warning("Import ProgressTemuanBPM: Unit kerja '{$row['unit_kerja']}' tidak valid. Baris dilewati: " . json_encode($row));
            return null;
        }

        return new ProgressTemuanInternal([
            'tahun'                                 => $row['tahun'],
            'bulan'                                 => $bulan,
            'kode_unit_kerja_eselon_i'              => $unitKerja,
            'rekomendasi_administratif'             => $rekomendasiAdministratif,
            'rekomendasi_keuangan'                  => $rekomendasiKeuangan,
            'nilai_keuangan'                        => $nilaiKeuangan,
            'rekomendasi_administratif_tl'          => $rekomendasiAdministratifTL,
            'rekomendasi_keuangan_tl'               => $rekomendasiKeuanganTL,
            'nilai_keuangan_tl'                     => $nilaiKeuanganTL,
            'persentase_rekomendasi_administratif_tl'   => $persentaseRekomendasiAdministratifTL,
            'persentase_rekomendasi_keuangan_tl'        => $persentaseRekomendasiKeuanganTL,
            'persentase_nilai_keuangan_tl'              => $persentaseNilaiKeuanganTL,
            'keterangan'                                => $row['keterangan'],
        ]);
    }

    public function rules(): array
    {
        return [
            '*.tahun' => 'required|integer|digits:4|min:1900|max:' . (date('Y') + 5),
            '*.bulan' => 'required',
            '*.unit_kerja' => 'required|string',
            '*.rekomendasi_administratif_jumlah' => 'required|integer|min:0',
            '*.rekomendasi_keuangan_jumlah' => 'required|integer|min:0',
            '*.nilai_keuangan_rp' => 'required|integer|min:0',
            '*.rekomendasi_administratif_yang_ditindaklanjuti_jumlah' => 'required|integer|min:0|lte:*.rekomendasi_administratif_jumlah',
            '*.rekomendasi_keuangan_yang_ditindaklanjuti_jumlah' => 'required|integer|min:0|lte:*.rekomendasi_keuangan_jumlah',
            '*.nilai_keuangan_yang_ditindaklanjuti_rp' => 'required|integer|min:0|lte:*.nilai_keuangan_rp',
        ];
    }

    public function customValidationMessages()
    {
        return [
            '*.tahun.required' => 'Kolom Tahun wajib diisi untuk setiap baris.',
            '*.bulan.required' => 'Kolom Bulan wajib diisi atau formatnya tidak valid untuk setiap baris.',
            '*.unit_kerja.required' => 'Kolom Unit Kerja wajib diisi.',
            '*.rekomendasi_administratif_jumlah.required' => 'Kolom Rekomendasi Administratif wajib diisi.',
            '*.rekomendasi_administratif_jumlah.integer' => 'Kolom Rekomendasi Administratif harus berupa angka.',
            '*.rekomendasi_administratif_jumlah.min' => 'Kolom Rekomendasi Administratif minimal 0.',
            '*.rekomendasi_administratif_yang_ditindaklanjuti_jumlah.lte' => 'Rekomendasi Administrasi yang ditindaklanjut tidak boleh melebihi Rekomendasi Administrasi.',
            '*.nilai_keuangan_yang_ditindaklanjuti_rp.lte' => 'Nilai Keuangan yang ditindaklanjuti tidak boleh melebihi Nilai Keuangan.',
        ];
    }

    public function headingRow(): int
    {
        return 1;
    }
}
