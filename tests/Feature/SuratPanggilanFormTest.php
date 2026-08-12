<?php

namespace Tests\Feature;

use App\Filament\Resources\SuratPanggilans\Pages\CreateSuratPanggilan;
use App\Filament\Resources\SuratPanggilans\Pages\EditSuratPanggilan;
use App\Models\Kelas;
use App\Models\Konselor;
use App\Models\Pelanggaran;
use App\Models\Siswa;
use App\Models\SuratPanggilan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SuratPanggilanFormTest extends TestCase
{
    use RefreshDatabase;

    private Siswa $siswaA;

    private Siswa $siswaB;

    private Konselor $konselor;

    private Pelanggaran $pelanggaranSiswaA;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);

        $kelas = Kelas::create(['nama_kelas' => 'X-A', 'tingkat' => 'X', 'wali_kelas' => 'Pak Amir']);
        $this->siswaA = Siswa::create(['nama' => 'Siswa A', 'nisn' => '111', 'jenis_kelamin' => 'L', 'kelas_id' => $kelas->id]);
        $this->siswaB = Siswa::create(['nama' => 'Siswa B', 'nisn' => '222', 'jenis_kelamin' => 'L', 'kelas_id' => $kelas->id]);
        $this->konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1']);

        $this->pelanggaranSiswaA = Pelanggaran::create([
            'siswa_id' => $this->siswaA->id, 'konselor_id' => $this->konselor->id,
            'tanggal_kejadian' => now(), 'kategori' => 'ringan',
            'deskripsi' => 'test', 'poin_pelanggaran' => 5, 'status' => 'baru',
        ]);
    }

    public function test_ganti_siswa_di_form_otomatis_mengosongkan_pelanggaran_terkait(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        Livewire::actingAs($admin)
            ->test(CreateSuratPanggilan::class)
            ->fillForm(['siswa_id' => $this->siswaA->id, 'pelanggaran_id' => $this->pelanggaranSiswaA->id])
            ->assertFormSet(['pelanggaran_id' => $this->pelanggaranSiswaA->id])
            ->fillForm(['siswa_id' => $this->siswaB->id])
            ->assertFormSet(['pelanggaran_id' => null]);
    }

    public function test_pelanggaran_yang_tidak_cocok_dengan_siswa_ditolak_saat_submit(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        // Opsi pelanggaran_id sendiri sudah difilter berdasarkan siswa yang
        // dipilih, jadi mengirim kombinasi yang tidak cocok (mis. lewat
        // request yang dimanipulasi) langsung ditolak validasi Select-nya —
        // bukan silently tersimpan dengan data yang tidak konsisten.
        Livewire::actingAs($admin)
            ->test(CreateSuratPanggilan::class)
            ->fillForm([
                'nomor_surat' => 'SP-001/BK/2026',
                'siswa_id' => $this->siswaB->id,
                'konselor_id' => $this->konselor->id,
                'pelanggaran_id' => $this->pelanggaranSiswaA->id,
                'perihal' => 'Pemanggilan Orang Tua/Wali',
                'tanggal_surat' => now()->format('Y-m-d'),
                'status' => 'belum_dikirim',
            ])
            ->call('create')
            ->assertHasFormErrors(['pelanggaran_id']);

        $this->assertSame(0, SuratPanggilan::count());
    }

    public function test_server_mengosongkan_pelanggaran_yang_tidak_cocok_saat_diedit(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $surat = SuratPanggilan::create([
            'nomor_surat' => 'SP-002/BK/2026',
            'siswa_id' => $this->siswaA->id,
            'konselor_id' => $this->konselor->id,
            'pelanggaran_id' => $this->pelanggaranSiswaA->id,
            'perihal' => 'Pemanggilan Orang Tua/Wali',
            'tanggal_surat' => now(),
            'status' => 'belum_dikirim',
        ]);

        Livewire::actingAs($admin)
            ->test(EditSuratPanggilan::class, ['record' => $surat->id])
            ->fillForm(['siswa_id' => $this->siswaB->id])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame($this->siswaB->id, $surat->fresh()->siswa_id);
        $this->assertNull($surat->fresh()->pelanggaran_id);
    }
}
