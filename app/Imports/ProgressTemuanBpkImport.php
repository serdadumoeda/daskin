<?php

namespace App\Imports;

use App\Models\ProgressTemuanBpk;
use App\Models\UnitKerjaEselonI;
use App\Models\SatuanKerja;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log; // Untuk logging jika ada masalah
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;

class ProgressTemuanBpkImport implements ToModel, WithHeadingRow, WithValidation, WithMultipleSheets, WithCalculatedFormulas
{
    use Importable;

    // Simpan pemetaan kode ke ID untuk efisiensi jika diperlukan,
    // atau validasi keberadaan kode.
    // Jika Excel berisi KODE (UKE1-XXX, SK-XXX) maka kita bisa langsung pakai.
    // Jika Excel berisi NAMA, maka perlu pencarian ID berdasarkan nama.
    // Asumsi Excel akan berisi KODE Unit Kerja dan Satuan Kerja.

    private $unitKerjaEselonIKodes;

    public function __construct()
    {
        // Ambil semua kode yang valid untuk validasi exists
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
            0 => new ProgressTemuanBpkImport(), // 0 = first sheet
        ];
    }

    public function model(array $row)
    {
        // Cek apakah kode unit kerja dan satuan kerja ada di database
        // Ini bisa juga dilakukan di rules() tapi kadang lebih fleksibel di sini untuk logging
        // if (!in_array($row['kode_unit_kerja_eselon_i'], $this->unitKerjaEselonIKodes)) {
        //     Log::warning("Import ProgressTemuanBPK: Kode Unit Kerja Eselon I '{$row['kode_unit_kerja_eselon_i']}' tidak ditemukan. Baris dilewati: " . json_encode($row));
        //     return null; // Lewati baris ini
        // }


        // Validasi tambahan atau transformasi data bisa dilakukan di sini jika perlu
        // sebelum mapping ke model.

        $rekomendasiAdministratif = (int)($row['rekomendasi_administratif_jumlah'] ?? 0);
        $rekomendasiKeuangan = (int)($row['rekomendasi_keuangan_jumlah'] ?? 0);
        $rekomendasiNilaiKeuangan = (int)($row['rekomendasi_nilai_keuangan_rp'] ?? 0);
        $tptd = (int)($row['tptd_jumlah'] ?? 0);
        $rekomendasiAdministratifTL = (int)($row['rekomendasi_administratif_yang_ditindaklanjuti_jumlah'] ?? 0);
        $rekomendasiKeuanganTL = (int)($row['rekomendasi_keuangan_yang_ditindaklanjuti_jumlah'] ?? 0);
        $rekomendasiNilaiKeuanganTL = (int)($row['rekomendasi_nilai_keuangan_yang_ditindaklanjuti_rp'] ?? 0);

        $persentaseRekomendasiAdministratifTL = $rekomendasiAdministratifTL ? round($rekomendasiAdministratifTL / $rekomendasiAdministratif, 2) : 0;
        $persentaseRekomendasiKeuanganTL = $rekomendasiKeuanganTL ? round($rekomendasiKeuanganTL / $rekomendasiKeuangan, 2) : 0;
        $persentaseRekomendasiNilaiKeuanganTL = $rekomendasiNilaiKeuanganTL ? round($rekomendasiNilaiKeuanganTL / $rekomendasiNilaiKeuangan, 2) : 0;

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

        return new ProgressTemuanBpk([
            'tahun'                                 => $row['tahun'],
            'bulan'                                 => $bulan,
            'kode_unit_kerja_eselon_i'              => $unitKerja,
            'rekomendasi_administratif'             => $rekomendasiAdministratif,
            'rekomendasi_keuangan'                  => $rekomendasiKeuangan,
            'rekomendasi_nilai_keuangan'            => $rekomendasiNilaiKeuangan,
            'tptd'                                  => $tptd,
            'rekomendasi_administratif_tl'          => $rekomendasiAdministratifTL,
            'rekomendasi_keuangan_tl'               => $rekomendasiKeuanganTL,
            'rekomendasi_nilai_keuangan_tl'         => $rekomendasiNilaiKeuanganTL,
            'persentase_rekomendasi_administratif_tl'   => $persentaseRekomendasiAdministratifTL,
            'persentase_rekomendasi_keuangan_tl'        => $persentaseRekomendasiKeuanganTL,
            'persentase_rekomendasi_nilai_keuangan_tl'  => $persentaseRekomendasiNilaiKeuanganTL,
            'keterangan'                                => $row['keterangan'],
            // Timestamp akan diisi otomatis oleh Eloquent jika $timestamps = true di model
            // Namun jika menggunakan ToModel dengan array, dan model memiliki $timestamps=true
            // Laravel Excel akan mencoba mengisi created_at/updated_at jika ada di $row
            // Jika tidak ada dan ingin diisi saat import, lebih baik tambahkan secara manual:
            // 'created_at' => Carbon::now(),
            // 'updated_at' => Carbon::now(),
            // Atau, jika menggunakan mass assignment dan $fillable, pastikan ada di sana.
            // Untuk ToModel, Eloquent akan handle timestamps saat save().
        ]);
    }

    public function rules(): array
    {
        return [
            '*.tahun' => 'required|integer|digits:4',
            '*.bulan' => 'required', // Validasi bulan lebih lanjut di model() atau dengan custom rule
            '*.unit_kerja' => 'required|string', // Validasi 'exists' bisa berat jika banyak row, jadi dicek di model()
            '*.rekomendasi_administratif_jumlah' => 'required|integer|min:0',
            '*.rekomendasi_keuangan_jumlah' => 'required|integer|min:0',
            '*.rekomendasi_nilai_keuangan_rp' => 'required|integer|min:0',
            '*.tptd_jumlah' => 'required|integer|min:0',
            '*.rekomendasi_administratif_yang_ditindaklanjuti_jumlah' => 'required|integer|min:0|lte:*.rekomendasi_administratif_jumlah',
            '*.rekomendasi_keuangan_yang_ditindaklanjuti_jumlah' => 'required|integer|min:0|lte:*.rekomendasi_keuangan_jumlah',
            '*.rekomendasi_nilai_keuangan_yang_ditindaklanjuti_rp' => 'required|integer|min:0|lte:*.rekomendasi_nilai_keuangan_rp',
            // Persentase dihitung, tidak perlu di Excel atau validasi di sini
        ];
    }

    public function headingRow(): int
    {
        return 1; // Asumsi baris pertama adalah heading
    }
}
