<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('persetujuan_rptka', function (Blueprint $table) {
            $table->dropColumn('lapangan_usaha_kbli');
            $table->dropColumn('status_pengajuan');
            $table->dropColumn('jumlah');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('persetujuan_rptka', function (Blueprint $table) {
            $table->integer('jumlah')->default(0);
            $table->string('lapangan_usaha_kbli', 255)->comment('Deskripsi Lapangan Usaha KBLI');
            $table->tinyInteger('status_pengajuan')->comment('1: Diterima, 2: Ditolak');
        });
    }
};
