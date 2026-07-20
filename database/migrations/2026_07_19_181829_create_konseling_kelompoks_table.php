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
        Schema::create('konseling_kelompoks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('konselor_id')->constrained()->cascadeOnDelete();
            $table->dateTime('tanggal');
            $table->string('kategori_masalah');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('konseling_kelompok_siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('konseling_kelompok_id')->constrained('konseling_kelompoks')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('konseling_kelompok_siswa');
        Schema::dropIfExists('konseling_kelompoks');
    }
};
