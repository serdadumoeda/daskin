<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progress_temuan_bpk', function (Blueprint $table) {
            $table->id(); // No (Kolom ID primary key auto-increment)
            $table->year('tahun'); // Tahun
            $table->tinyInteger('bulan')->comment('1-12 mewakili Januari-Desember'); // Bulan

            $table->string('kode_unit_kerja_eselon_i'); // Unit Kerja (Foreign Key)

            $table->integer('rekomendasi_administratif')->default(0);
            $table->integer('rekomendasi_keuangan')->default(0);
            $table->bigInteger('rekomendasi_nilai_keuangan')->default(0);
            $table->integer('tptd')->default(0);

            $table->integer('rekomendasi_administratif_tl')->default(0);
            $table->integer('rekomendasi_keuangan_tl')->default(0);
            $table->bigInteger('rekomendasi_nilai_keuangan_tl')->default(0);

            $table->decimal('persentase_rekomendasi_administratif_tl', 8, 4)->default(0.0);
            $table->decimal('persentase_rekomendasi_keuangan_tl', 8, 4)->default(0.0);
            $table->decimal('persentase_rekomendasi_nilai_keuangan_tl', 8, 4)->default(0.0);
            // $table->decimal('persentase_tptd', 8, 6)->default(0.0);

            $table->timestamps(); // created_at dan updated_at

            // Foreign key constraints
            $table->foreign('kode_unit_kerja_eselon_i')
                  ->references('kode_uke1')
                  ->on('unit_kerja_eselon_i')
                  ->onDelete('cascade') // Jika Unit Kerja Eselon I dihapus, data progress terkait juga terhapus
                  ->onUpdate('cascade');

            // Index untuk performa query
            $table->index(['tahun', 'bulan']);
            $table->index('kode_unit_kerja_eselon_i');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progress_temuan_bpk');
    }
};
