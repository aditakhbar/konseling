<?php

namespace Tests\Feature;

use App\Filament\Resources\Pelanggarans\PelanggaranResource;
use App\Filament\Resources\SesiKonselings\SesiKonselingResource;
use App\Models\Kelas;
use App\Models\Konselor;
use App\Models\Pelanggaran;
use App\Models\SesiKonseling;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class KonselorScopingTest extends TestCase
{
    use RefreshDatabase;

    private Konselor $konselorA;

    private Konselor $konselorB;

    private Siswa $siswa;

    protected function setUp(): void
    {
        parent::setUp();

        $this->konselorA = Konselor::create(['nama' => 'Konselor A', 'nip' => '1', 'no_hp' => '1', 'bidang_keahlian' => 'Umum']);
        $this->konselorB = Konselor::create(['nama' => 'Konselor B', 'nip' => '2', 'no_hp' => '2', 'bidang_keahlian' => 'Umum']);

        $kelas = Kelas::create(['nama_kelas' => 'X-A', 'tingkat' => 'X', 'wali_kelas' => 'Pak Amir']);
        $this->siswa = Siswa::create(['nama' => 'Siswa Test', 'nisn' => '111', 'jenis_kelamin' => 'L', 'kelas_id' => $kelas->id]);

        SesiKonseling::create([
            'siswa_id' => $this->siswa->id, 'konselor_id' => $this->konselorA->id,
            'jadwal' => now(), 'kategori_masalah' => 'akademik', 'status' => 'terjadwal',
        ]);
        SesiKonseling::create([
            'siswa_id' => $this->siswa->id, 'konselor_id' => $this->konselorA->id,
            'jadwal' => now(), 'kategori_masalah' => 'pribadi', 'status' => 'terjadwal',
        ]);
        SesiKonseling::create([
            'siswa_id' => $this->siswa->id, 'konselor_id' => $this->konselorB->id,
            'jadwal' => now(), 'kategori_masalah' => 'sosial', 'status' => 'terjadwal',
        ]);

        Pelanggaran::create([
            'siswa_id' => $this->siswa->id, 'konselor_id' => $this->konselorA->id,
            'tanggal_kejadian' => now(), 'kategori' => 'ringan', 'deskripsi' => 'test', 'poin_pelanggaran' => 5, 'status' => 'baru',
        ]);
        Pelanggaran::create([
            'siswa_id' => $this->siswa->id, 'konselor_id' => $this->konselorB->id,
            'tanggal_kejadian' => now(), 'kategori' => 'ringan', 'deskripsi' => 'test', 'poin_pelanggaran' => 5, 'status' => 'baru',
        ]);
    }

    public function test_guru_bk_hanya_melihat_sesi_konseling_miliknya_sendiri(): void
    {
        $guruBk = User::factory()->create(['konselor_id' => $this->konselorA->id]);
        $this->actingAs($guruBk);

        $this->assertSame(2, SesiKonselingResource::getEloquentQuery()->count());
    }

    public function test_admin_tanpa_konselor_id_melihat_semua_sesi_konseling(): void
    {
        $admin = User::factory()->create(['konselor_id' => null]);
        $this->actingAs($admin);

        $this->assertSame(3, SesiKonselingResource::getEloquentQuery()->count());
    }

    public function test_guru_bk_hanya_melihat_pelanggaran_miliknya_sendiri(): void
    {
        $guruBk = User::factory()->create(['konselor_id' => $this->konselorB->id]);
        $this->actingAs($guruBk);

        $this->assertSame(1, PelanggaranResource::getEloquentQuery()->count());
    }

    public function test_admin_tanpa_konselor_id_melihat_semua_pelanggaran(): void
    {
        $admin = User::factory()->create(['konselor_id' => null]);
        $this->actingAs($admin);

        $this->assertSame(2, PelanggaranResource::getEloquentQuery()->count());
    }

    public function test_admin_dengan_konselor_id_tetap_melihat_semua_sesi_konseling(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);

        $admin = User::factory()->create(['konselor_id' => $this->konselorA->id]);
        $admin->assignRole('Admin');
        $this->actingAs($admin);

        $this->assertSame(3, SesiKonselingResource::getEloquentQuery()->count());
    }

    public function test_admin_dengan_konselor_id_tetap_melihat_semua_pelanggaran(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);

        $admin = User::factory()->create(['konselor_id' => $this->konselorB->id]);
        $admin->assignRole('Admin');
        $this->actingAs($admin);

        $this->assertSame(2, PelanggaranResource::getEloquentQuery()->count());
    }
}
