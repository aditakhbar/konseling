<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;

class KelasNamaUniqueMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_migration_gagal_dengan_pesan_jelas_kalau_ada_nama_kelas_kembar(): void
    {
        // RefreshDatabase sudah menjalankan migration ini sekali (constraint-nya
        // sudah aktif) — lepas dulu supaya baris kembar bisa disisipkan, lalu
        // jalankan ulang up() secara langsung untuk menguji pengecekannya.
        Schema::table('kelas', fn ($table) => $table->dropUnique(['nama_kelas']));

        DB::table('kelas')->insert([
            ['nama_kelas' => 'X-Z', 'tingkat' => 'X', 'wali_kelas' => 'Pak A', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kelas' => 'X-Z', 'tingkat' => 'X', 'wali_kelas' => 'Pak B', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $migration = require database_path('migrations/2026_08_12_110659_add_unique_constraint_to_kelas_nama_kelas.php');

        try {
            $migration->up();
            $this->fail('Migration seharusnya melempar RuntimeException karena ada nama_kelas kembar.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('X-Z', $e->getMessage());
            $this->assertStringContainsString('kembar', $e->getMessage());
        }
    }

    public function test_migration_berhasil_kalau_tidak_ada_nama_kelas_kembar(): void
    {
        Schema::table('kelas', fn ($table) => $table->dropUnique(['nama_kelas']));

        DB::table('kelas')->insert([
            ['nama_kelas' => 'X-A', 'tingkat' => 'X', 'wali_kelas' => 'Pak A', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kelas' => 'X-B', 'tingkat' => 'X', 'wali_kelas' => 'Pak B', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $migration = require database_path('migrations/2026_08_12_110659_add_unique_constraint_to_kelas_nama_kelas.php');
        $migration->up();

        // Constraint-nya benar-benar aktif lagi sekarang.
        $this->expectException(\Illuminate\Database\QueryException::class);
        DB::table('kelas')->insert([
            'nama_kelas' => 'X-A', 'tingkat' => 'X', 'wali_kelas' => 'Pak C', 'created_at' => now(), 'updated_at' => now(),
        ]);
    }
}
