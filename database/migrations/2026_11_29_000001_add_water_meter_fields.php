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
        // 1. Tambah kolom tarif_per_m3 di tabel pengaturans
        Schema::table('pengaturans', function (Blueprint $table) {
            if (! Schema::hasColumn('pengaturans', 'tarif_per_m3')) {
                $table->decimal('tarif_per_m3', 15, 2)->default(1000)->after('nama_lingkungan');
            }
        });

        // 2. Tambah kolom meteran air di tabel tagihans
        Schema::table('tagihans', function (Blueprint $table) {
            if (! Schema::hasColumn('tagihans', 'meter_awal')) {
                $table->decimal('meter_awal', 10, 2)->default(0)->after('tahun');
            }
            if (! Schema::hasColumn('tagihans', 'meter_akhir')) {
                $table->decimal('meter_akhir', 10, 2)->default(0)->after('meter_awal');
            }
            if (! Schema::hasColumn('tagihans', 'jumlah_pemakaian')) {
                $table->decimal('jumlah_pemakaian', 10, 2)->default(0)->after('meter_akhir');
            }
            if (! Schema::hasColumn('tagihans', 'tarif_per_m3')) {
                $table->decimal('tarif_per_m3', 15, 2)->default(1000)->after('jumlah_pemakaian');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengaturans', function (Blueprint $table) {
            if (Schema::hasColumn('pengaturans', 'tarif_per_m3')) {
                $table->dropColumn('tarif_per_m3');
            }
        });

        Schema::table('tagihans', function (Blueprint $table) {
            $table->dropColumn(['meter_awal', 'meter_akhir', 'jumlah_pemakaian', 'tarif_per_m3']);
        });
    }
};
