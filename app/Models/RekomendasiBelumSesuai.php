<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekomendasiBelumSesuai extends Model
{
    use HasFactory;

    protected $table = 'rekomendasi_belum_sesuai';

    protected $fillable = [
        'tahun',
        'bulan',
        'unit_eselon_i',
        'jumlah_rekomendasi_belum_sesuai'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
    */
    protected $cast = [
        'tahun' => 'integer',
        'bulan' => 'integer',
        'unit_eselon_i' => 'integer',
        'jumlah_rekomendasi_belum_sesuai' => 'integer'
    ];
}
