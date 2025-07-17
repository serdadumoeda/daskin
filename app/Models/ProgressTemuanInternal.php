<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgressTemuanInternal extends Model
{
    use HasFactory;

    protected $table = 'progress_temuan_internal';

    protected $fillable = [
        'tahun',
        'bulan',
        'kode_unit_kerja_eselon_i',
        'rekomendasi_administratif',
        'rekomendasi_keuangan',
        'nilai_keuangan',
        'rekomendasi_administratif_tl',
        'rekomendasi_keuangan_tl',
        'nilai_keuangan_tl',
        'persentase_rekomendasi_administratif_tl',
        'persentase_rekomendasi_keuangan_tl',
        'persentase_nilai_keuangan_tl',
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
        'nilai_keuangan' => 'integer',
        'rekomendasi_administratif_tl' => 'integer',
        'rekomendasi_keuangan_tl' => 'integer',
        'nilai_keuangan_tl' => 'integer',
        'persentase_rekomendasi_administratif_tl' => 'float',
        'persentase_rekomendasi_keuangan_tl' => 'float',
        'persentase_nilai_keuangan_tl' => 'float',
        'keterangan' => 'string'
    ];

    /**
     * Relasi ke Unit Kerja Eselon I.
     */
    public function unitKerjaEselonI(): BelongsTo
    {
        // Pastikan foreignKey dan ownerKey sudah benar sesuai skema tabel Anda
        // Jika primary key di unit_kerja_eselon_i adalah 'kode_uke1' (string)
        return $this->belongsTo(UnitKerjaEselonI::class, 'kode_unit_kerja_eselon_i', 'kode_uke1');
    }

    /**
     * Relasi ke Satuan Kerja.
     */
    public function satuanKerja(): BelongsTo
    {
        // Pastikan foreignKey dan ownerKey sudah benar sesuai skema tabel Anda
        // Jika primary key di satuan_kerja adalah 'kode_sk' (string)
        return $this->belongsTo(SatuanKerja::class, 'kode_satuan_kerja', 'kode_sk');
    }
}
