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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama Kepala Keluarga
            $table->string('no_hp')->unique(); // Nomor WhatsApp untuk login
            $table->string('password');
            $table->enum('role', ['admin', 'masyarakat'])->default('masyarakat');
            $table->string('blok_rumah')->nullable(); // Aturan 1 Akun = 1 Rumah/KK
            $table->decimal('lebar_rumah', 8, 2)->default(0); // Lebar depan rumah dalam meter
            $table->unsignedInteger('jumlah_anggota_keluarga')->default(1); // Jumlah anggota keluarga yang tinggal
            $table->enum('status_akun', ['aktif', 'pending', 'nonaktif'])->default('aktif');
            $table->boolean('must_change_password')->default(false); // Wajib ganti password awal jika diimport
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('no_hp')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
