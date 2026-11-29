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
        Schema::create('tagihans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('bulan'); // 1-12
            $table->unsignedSmallInteger('tahun');

            // Snapshot data pemakaian meteran air
            $table->decimal('meter_awal', 10, 2)->default(0); // Angka meteran bulan lalu
            $table->decimal('meter_akhir', 10, 2)->default(0); // Angka meteran bulan terakhir/ini
            $table->decimal('jumlah_pemakaian', 10, 2)->default(0); // meter_akhir - meter_awal (m3)
            $table->decimal('tarif_per_m3', 15, 2)->default(1000); // Tarif per meter kubik saat tagihan digenerate

            // Legacy fields (default 0)
            $table->decimal('lebar_rumah', 8, 2)->default(0);
            $table->decimal('tarif_per_meter_lebar', 15, 2)->default(0);
            $table->unsignedInteger('jumlah_anggota_keluarga')->default(0);
            $table->decimal('tarif_per_anggota', 15, 2)->default(0);
            $table->decimal('biaya_dasar', 15, 2)->default(0);

            $table->decimal('total_tagihan', 15, 2); // jumlah_pemakaian * tarif_per_m3
            $table->enum('status', ['belum_bayar', 'menunggu_verifikasi', 'lunas', 'ditolak'])->default('belum_bayar');
            $table->string('bukti_bayar')->nullable(); // Foto bukti transfer/QRIS
            $table->text('catatan_admin')->nullable(); // Alasan jika ditolak / catatan bendahara
            $table->enum('metode_bayar', ['qris', 'tunai_admin'])->nullable();
            $table->timestamp('tanggal_bayar')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'bulan', 'tahun'], 'user_periode_tagihan_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tagihans');
    }
};
