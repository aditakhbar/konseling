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
        // Deteksi duplikat lebih dulu dan gagalkan migration dengan pesan
        // yang jelas (nama + ID baris yang bentrok), bukan biarkan lolos ke
        // raw SQL "Integrity constraint violation" dari $table->unique() —
        // duplikat harus dirapikan manual (gabung/hapus/ubah salah satunya),
        // bukan sesuatu yang aman digabung otomatis oleh migration ini
        // (bisa bikin siswa di kelas itu ke-relasikan ke record yang salah).
        $duplikat = DB::table('kelas')
            ->select('nama_kelas', DB::raw('count(*) as jumlah'), DB::raw('group_concat(id) as id_baris'))
            ->groupBy('nama_kelas')
            ->having('jumlah', '>', 1)
            ->get();

        if ($duplikat->isNotEmpty()) {
            $daftar = $duplikat
                ->map(fn ($d) => "\"{$d->nama_kelas}\" (ID: {$d->id_baris})")
                ->implode(', ');

            throw new RuntimeException(
                "Tidak bisa menambahkan unique constraint ke kelas.nama_kelas: ".
                "ada nama kelas kembar di database — {$daftar}. ".
                'Rapikan dulu manual (gabung/hapus/ubah salah satunya, termasuk pindahkan siswa yang terkait) sebelum migrate lagi.'
            );
        }

        Schema::table('kelas', function (Blueprint $table) {
            $table->unique('nama_kelas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->dropUnique(['nama_kelas']);
        });
    }
};
