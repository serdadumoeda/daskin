<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rptka extends Model
{
    use HasFactory;

    protected $table = 'rptka';

    protected $fillable = [
        'tahun',
        'bulan',
        'status_pengajuan',
        'jumlah',
    ];

    public const STATUS_PENGAJUAN_OPTIONS = [
        1 => 'Pengajuan',
        2 => 'Diterima',
        3 => 'Ditolak',
        4 => 'Dikembalikan',
    ];

    public function getStatusPengajuanTextAttribute(): string
    {
        return self::STATUS_PENGAJUAN_OPTIONS[$this->status_pengajuan] ?? 'Tidak Diketahui';
    }
}
