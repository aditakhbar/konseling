<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            $table->string('password')->nullable()->after('no_hp_ortu');
        });

        DB::table('siswas')->whereNull('password')->orderBy('id')->each(function ($siswa) {
            DB::table('siswas')
                ->where('id', $siswa->id)
                ->update(['password' => Hash::make($siswa->nisn)]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            $table->dropColumn('password');
        });
    }
};
