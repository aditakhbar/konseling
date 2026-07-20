<?php

namespace Tests\Feature;

use App\Filament\Resources\PengajuanKonselings\Pages\ListPengajuanKonselings;
use App\Models\Kelas;
use App\Models\KategoriMasalah;
use App\Models\Konselor;
use App\Models\PengajuanKonseling;
use App\Models\SesiKonseling;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PengajuanKonselingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        KategoriMasalah::factory()->create(['nama' => 'akademik']);
    }

    public function test_form_pengajuan_konseling_dapat_disimpan(): void
    {
        $response = $this->post(route('layanan.simpan'), [
            'nama' => 'Budi Tester',
            'nisn' => '1234567890',
            'kelas' => 'X-A',
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Kesulitan mengikuti pelajaran matematika',
            'kontak_wa' => '081200000000',
        ]);

        $response->assertRedirect(route('layanan'));

        $this->assertDatabaseHas('pengajuan_konselings', [
            'nama' => 'Budi Tester',
            'status' => 'baru',
        ]);
    }

    public function test_rate_limit_membatasi_pengiriman_berulang(): void
    {
        $payload = [
            'nama' => 'Budi Tester',
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Keluhan test',
            'kontak_wa' => '081200000000',
        ];

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('layanan.simpan'), $payload)->assertRedirect(route('layanan'));
        }

        $this->post(route('layanan.simpan'), $payload)->assertStatus(429);
    }

    public function test_action_tindak_lanjuti_membuat_sesi_konseling(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $konselor = Konselor::create([
            'nama' => 'Bu Siti',
            'nip' => '123456',
            'no_hp' => '0812',
            'bidang_keahlian' => 'Umum',
        ]);
        $kelas = Kelas::create([
            'nama_kelas' => 'X-A',
            'tingkat' => 'X',
            'wali_kelas' => 'Pak Amir',
        ]);
        $pengajuan = PengajuanKonseling::create([
            'nama' => 'Budi Tester',
            'nisn' => '1234567890',
            'kelas' => 'X-A',
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Kesulitan mengikuti pelajaran matematika',
            'kontak_wa' => '081200000000',
            'status' => 'baru',
        ]);

        Livewire::actingAs($admin)
            ->test(ListPengajuanKonselings::class)
            ->callTableAction('tindakLanjuti', $pengajuan, data: [
                'siswa_nama' => $pengajuan->nama,
                'siswa_nisn' => $pengajuan->nisn,
                'siswa_jenis_kelamin' => 'L',
                'siswa_kelas_id' => $kelas->id,
                'konselor_id' => $konselor->id,
                'jadwal' => now()->addDay()->format('Y-m-d H:i:s'),
            ])
            ->assertHasNoTableActionErrors();

        $pengajuan->refresh();

        $this->assertSame('ditindaklanjuti', $pengajuan->status);
        $this->assertNotNull($pengajuan->siswa_id);
        $this->assertNotNull($pengajuan->sesi_konseling_id);
        $this->assertSame(1, SesiKonseling::count());
    }

    public function test_action_tolak_mengubah_status_menjadi_ditolak(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $pengajuan = PengajuanKonseling::create([
            'nama' => 'Budi Tester',
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Keluhan test',
            'kontak_wa' => '081200000000',
            'status' => 'baru',
        ]);

        Livewire::actingAs($admin)
            ->test(ListPengajuanKonselings::class)
            ->callTableAction('tolak', $pengajuan, data: [
                'catatan_admin' => 'Sudah ditangani wali kelas.',
            ])
            ->assertHasNoTableActionErrors();

        $pengajuan->refresh();

        $this->assertSame('ditolak', $pengajuan->status);
        $this->assertSame('Sudah ditangani wali kelas.', $pengajuan->catatan_admin);
    }
}
