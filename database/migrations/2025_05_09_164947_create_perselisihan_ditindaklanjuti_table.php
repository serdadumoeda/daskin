<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perselisihan_ditindaklanjuti', function (Blueprint $table) {
            $table->id();
            $table->year('tahun');
            $table->tinyInteger('bulan')->comment('1-12'); // Pastikan kolom ini ada
            $table->string('provinsi');
            $table->integer('jenis_perselisihan');
            $table->integer('jumlah_perselisihan')->default(0);
            $table->integer('bipartit')->default(0);
            $table->integer('mediasi_pb')->default(0);
            $table->integer('mediasi_anjuran')->default(0);
            $table->integer('konsiliasi_hi')->default(0);
            $table->integer('arbitrase_hi')->default(0);
            $table->integer('hakim_hi')->default(0);
            $table->integer('jumlah_perselisihan_selesai')->default(0);
            $table->integer('sisa_kasus')->default(0);
            $table->timestamps();

            $table->index(['tahun', 'bulan']);
            $table->index('provinsi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perselisihan_ditindaklanjuti');
    }
};
