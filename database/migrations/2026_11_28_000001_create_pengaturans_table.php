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
        Schema::create('pengaturans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lingkungan')->default('RT 05 / RW 02');
            $table->decimal('tarif_per_m3', 15, 2)->default(1000); // Tarif air per meter kubik (m3)
            $table->string('gambar_qris')->nullable(); // Path foto QR Code QRIS di storage/app/public/qris
            $table->decimal('tarif_per_meter_lebar', 15, 2)->default(0);
            $table->decimal('tarif_per_anggota', 15, 2)->default(0);
            $table->decimal('biaya_dasar', 15, 2)->default(0);
            $table->text('catatan_qris')->nullable(); // Catatan panduan bayar QRIS
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaturans');
    }
};
