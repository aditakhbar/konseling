<?php

use App\Models\Kelas;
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
        Schema::table('siswas', function (Blueprint $table) {
            $table->foreignId('kelas_id')->nullable()->after('nisn')->constrained('kelas')->nullOnDelete();
            $table->string('nama_ortu')->nullable()->after('kelas');
            $table->string('no_hp_ortu')->nullable()->after('nama_ortu');
        });

        $namaKelasUnik = DB::table('siswas')->whereNotNull('kelas')->distinct()->pluck('kelas');

        foreach ($namaKelasUnik as $namaKelas) {
            $kelasId = Kelas::firstOrCreate(['nama_kelas' => $namaKelas])->id;

            DB::table('siswas')->where('kelas', $namaKelas)->update(['kelas_id' => $kelasId]);
        }

        Schema::table('siswas', function (Blueprint $table) {
            $table->dropColumn('kelas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            $table->string('kelas')->nullable();
        });

        DB::table('siswas')
            ->join('kelas', 'siswas.kelas_id', '=', 'kelas.id')
            ->update(['siswas.kelas' => DB::raw('kelas.nama_kelas')]);

        Schema::table('siswas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kelas_id');
            $table->dropColumn(['nama_ortu', 'no_hp_ortu']);
        });
    }
};
