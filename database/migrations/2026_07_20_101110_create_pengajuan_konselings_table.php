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
        Schema::create('pengajuan_konselings', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nisn')->nullable();
            $table->string('kelas')->nullable();
            $table->string('kategori_masalah');
            $table->text('keluhan');
            $table->string('kontak_wa')->nullable();
            $table->dateTime('jadwal_diinginkan')->nullable();
            $table->string('status')->default('baru');
            $table->foreignId('siswa_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('sesi_konseling_id')->nullable()->constrained('sesi_konselings')->nullOnDelete();
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_konselings');
    }
};
