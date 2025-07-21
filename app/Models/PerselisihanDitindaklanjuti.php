<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerselisihanDitindaklanjuti extends Model
{
    use HasFactory;

    protected $table = 'perselisihan_ditindaklanjuti';

    protected $fillable = [
        'tahun', // Tahun pengaduan/pencatatan
        'bulan', // Bulan pengaduan/pencatatan
        'provinsi',
        'jenis_perselisihan', // Teks: Perselisihan Hak, Kepentingan, PHK, SP/SB
        'jumlah_perselisihan',
        'bipartit',
        'mediasi_pb',
        'mediasi_anjuran',
        'konsiliasi_hi',
        'arbitrase_hi',
        'hakim_hi',
        'jumlah_perselisihan_selesai',
        'sisa_kasus'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tahun' => 'integer',
        'bulan' => 'integer',
        'jenis_perselisihan' => 'integer', // Teks: Perselisihan Hak, Kepentingan, PHK, SP/SB
        'jumlah_perselisihan' => 'integer',
        'bipartit' => 'integer',
        'mediasi_pb' => 'integer',
        'mediasi_anjuran' => 'integer',
        'konsiliasi_hi' => 'integer',
        'arbitrase_hi' => 'integer',
        'hakim_hi' => 'integer',
        'jumlah_perselisihan_selesai' => 'integer',
        'sisa_kasus' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Jika Jenis Perselisihan atau Cara Penyelesaian memiliki daftar tetap,
    // Anda bisa membuat konstanta atau accessor di sini.
    // Contoh:
    public const JENIS_PERSELISIHAN_HAK = 'Perselisihan Hak';
    public const JENIS_PERSELISIHAN_KEPENTINGAN = 'Perselisihan Kepentingan';
    public const JENIS_PERSELISIHAN_PHK = 'Perselisihan PHK';
    public const JENIS_PERSELISIHAN_SPSB = 'Perselisihan SP/SB';

    public const JENIS_PERSELISIHAN = [
        1 => 'Perselisihan Hak',
        2 => 'Perselisihan Kepentingan',
        3 => 'Perselisihan PHK',
        4 => 'Perselisihan SP/PB'
    ];

    public static function getJenisPerselisihanOptions(): array
    {
        return [
            self::JENIS_PERSELISIHAN_HAK => 'Perselisihan Hak',
            self::JENIS_PERSELISIHAN_KEPENTINGAN => 'Perselisihan Kepentingan',
            self::JENIS_PERSELISIHAN_PHK => 'Perselisihan PHK',
            self::JENIS_PERSELISIHAN_SPSB => 'Perselisihan SP/SB',
            // Tambahkan opsi lain jika ada
        ];
    }

    public const CARA_PENYELESAIAN_BIPARTIT = 'Bipartit';
    public const CARA_PENYELESAIAN_MEDIASI = 'Mediasi';
    public const CARA_PENYELESAIAN_KONSOLIASI = 'Konsoliasi';
    public const CARA_PENYELESAIAN_ARBITRASI = 'Arbitrasi';

    public static function getCaraPenyelesaianOptions(): array
    {
        return [
            self::CARA_PENYELESAIAN_BIPARTIT => 'Bipartit',
            self::CARA_PENYELESAIAN_MEDIASI => 'Mediasi',
            self::CARA_PENYELESAIAN_KONSOLIASI => 'Konsoliasi',
            self::CARA_PENYELESAIAN_ARBITRASI => 'Arbitrasi',
            // Tambahkan opsi lain jika ada
        ];
    }
}
