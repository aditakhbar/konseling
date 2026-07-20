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
        Schema::create('surat_panggilans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat')->unique();
            $table->foreignId('siswa_id')->constrained()->cascadeOnDelete();
            $table->foreignId('konselor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pelanggaran_id')->nullable()->constrained('pelanggarans')->nullOnDelete();
            $table->string('perihal');
            $table->text('keterangan')->nullable();
            $table->date('tanggal_surat');
            $table->dateTime('tanggal_pertemuan')->nullable();
            $table->string('status')->default('belum_dikirim');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_panggilans');
    }
};
