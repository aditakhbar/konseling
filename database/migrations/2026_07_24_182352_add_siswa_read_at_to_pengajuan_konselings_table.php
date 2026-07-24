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
        Schema::table('pengajuan_konselings', function (Blueprint $table) {
            $table->timestamp('siswa_read_at')->nullable()->after('catatan_admin');
        });

        // Data lama dianggap sudah dilihat siswa agar tidak muncul sebagai
        // "belum dibaca" begitu kolom ini ditambahkan.
        DB::table('pengajuan_konselings')->update(['siswa_read_at' => DB::raw('created_at')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengajuan_konselings', function (Blueprint $table) {
            $table->dropColumn('siswa_read_at');
        });
    }
};
