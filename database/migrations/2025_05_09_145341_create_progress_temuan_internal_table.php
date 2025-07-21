<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progress_temuan_internal', function (Blueprint $table) {
            $table->id();
            $table->year('tahun');
            $table->tinyInteger('bulan')->comment('1-12 mewakili Januari-Desember');

            $table->string('kode_unit_kerja_eselon_i');

            $table->integer('rekomendasi_administratif')->default(0);
            $table->integer('rekomendasi_keuangan')->default(0);
            $table->bigInteger('nilai_keuangan')->default(0);

            $table->integer('rekomendasi_administratif_tl')->default(0);
            $table->integer('rekomendasi_keuangan_tl')->default(0);
            $table->bigInteger('nilai_keuangan_tl')->default(0);

            $table->decimal('persentase_rekomendasi_administratif_tl', 8, 4)->default(0.0);
            $table->decimal('persentase_rekomendasi_keuangan_tl', 8, 4)->default(0.0);
            $table->decimal('persentase_nilai_keuangan_tl', 8, 4)->default(0.0);
            $table->string('keterangan')->nullable();

            $table->timestamps();

            $table->foreign('kode_unit_kerja_eselon_i')
                  ->references('kode_uke1')
                  ->on('unit_kerja_eselon_i')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->index(['tahun', 'bulan']);
            $table->index('kode_unit_kerja_eselon_i');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progress_temuan_internal');
    }
};
