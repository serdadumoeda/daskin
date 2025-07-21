<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgressTemuanBpk extends Model
{
    use HasFactory;

    protected $table = 'progress_temuan_bpk';

    protected $fillable = [
        'tahun',
        'bulan',
        'kode_unit_kerja_eselon_i',
        'rekomendasi_administratif',
        'rekomendasi_keuangan',
        'rekomendasi_nilai_keuangan',
        'tptd',
        'rekomendasi_administratif_tl',
        'rekomendasi_keuangan_tl',
        'rekomendasi_nilai_keuangan_tl',
        'persentase_rekomendasi_administratif_tl',
        'persentase_rekomendasi_keuangan_tl',
        'persentase_rekomendasi_nilai_keuangan_tl',
        'keterangan'
    ];

    /**
     * Definisi tipe data untuk casting otomatis.
     */
    protected $casts = [
        'tahun' => 'integer',
        'bulan' => 'integer',
        'rekomendasi_administratif' => 'integer',
        'rekomendasi_keuangan' => 'integer',
        'rekomendasi_nilai_keuangan' => 'integer',
        'tptd' => 'integer',
        'rekomendasi_administratif_tl' => 'integer',
        'rekomendasi_keuangan_tl' => 'integer',
        'rekomendasi_nilai_keuangan_tl' => 'integer',
        'persentase_rekomendasi_administratif_tl' => 'float',
        'persentase_rekomendasi_keuangan_tl' => 'float',
        'persentase_rekomendasi_nilai_keuangan_tl' => 'float',
        'keterangan' => 'string'
    ];

    /**
     * Relasi ke Unit Kerja Eselon I.
     */
    public function unitKerjaEselonI(): BelongsTo
    {
        return $this->belongsTo(UnitKerjaEselonI::class, 'kode_unit_kerja_eselon_i', 'kode_uke1');
    }

    /**
     * Relasi ke Satuan Kerja.
     */
    public function satuanKerja(): BelongsTo
    {
        return $this->belongsTo(SatuanKerja::class, 'kode_satuan_kerja', 'kode_sk');
    }

    // Opsional: Accessor untuk menghitung persentase jika tidak ingin menyimpannya langsung
    // atau untuk validasi/formatting.
    // Contoh:
    // public function getCalculatedPersentaseAdministratifAttribute(): float
    // {
    //     if ($this->temuan_administratif_kasus > 0) {
    //         return round(($this->tindak_lanjut_administratif_kasus / $this->temuan_administratif_kasus) * 100, 2);
    //     }
    //     return 0.0;
    // }
}
