<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("CREATE OR REPLACE VIEW public.vw_penanganan_kasus
                AS SELECT tahun,
                    bulan,
                    sum(
                        CASE
                            WHEN lower(putusan::text) = 'menang'::text THEN 1
                            ELSE 0
                        END) AS total_menang,
                    sum(
                        CASE
                            WHEN lower(putusan::text) = 'kalah'::text THEN 1
                            ELSE 0
                        END) AS total_kalah
                FROM jumlah_penanganan_kasus jpk
                GROUP BY tahun, bulan
                ORDER BY bulan
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW vw_penanganan_kasus");
    }
};
