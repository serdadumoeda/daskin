<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersetujuanRptka extends Model
{
    use HasFactory;

    protected $table = 'persetujuan_rptka';

    protected $fillable = [
        'tahun',
        'bulan',
        'jenis_kelamin',
        'negara_asal',
        'jabatan',
        'provinsi_penempatan',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'bulan' => 'integer',
        'jenis_kelamin' => 'integer',
        'jabatan' => 'integer',
        'provinsi_penempatan' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public const JENIS_KELAMIN_OPTIONS = [
        1 => 'Laki-laki',
        2 => 'Perempuan',
    ];

    public const JABATAN_OPTIONS = [
        1 => 'Advisor/Consultant',
        2 => 'Direksi',
        3 => 'Komisaris',
        4 => 'Manager',
        5 => 'Profesional',
    ];

    public const STATUS_PENGAJUAN_OPTIONS = [
        1 => 'Pengajuan',
        2 => 'Diterima',
        3 => 'Ditolak',
        4 => 'Dikembalikan'
    ];

    public function getJenisKelaminTextAttribute(): string
    {
        return self::JENIS_KELAMIN_OPTIONS[$this->jenis_kelamin] ?? 'Tidak Diketahui';
    }

    public function getJabatanTextAttribute(): string
    {
        return self::JABATAN_OPTIONS[$this->jabatan] ?? 'Tidak Diketahui';
    }
}
