<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemantauanTLBPK extends Model
{
    use HasFactory;

    protected $table = 'pemantauan_tl_bpk';

    protected $fillable = [
        'tahun',
        'bulan',
        'sesuai',
        'belum_sesuai',
        'belum_ditindaklanjuti',
        'tptd'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tahun' => 'integer',
        'bulan' => 'integer',
        'sesuai' => 'integer',
        'belum_sesuai' => 'integer',
        'belum_ditindaklanjuti' => 'integer',
        'tptd' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
