<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\Konselor;
use App\Models\Siswa;
use App\Models\SuratPanggilan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SuratPanggilanPdfTest extends TestCase
{
    use RefreshDatabase;

    private SuratPanggilan $surat;

    private Konselor $konselorA;

    private Konselor $konselorB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->konselorA = Konselor::create(['nama' => 'Konselor A', 'nip' => '1', 'no_hp' => '1', 'bidang_keahlian' => 'Umum']);
        $this->konselorB = Konselor::create(['nama' => 'Konselor B', 'nip' => '2', 'no_hp' => '2', 'bidang_keahlian' => 'Umum']);

        $kelas = Kelas::create(['nama_kelas' => 'X-A', 'tingkat' => 'X', 'wali_kelas' => 'Pak Amir']);
        $siswa = Siswa::create(['nama' => 'Siswa Test', 'nisn' => '111', 'jenis_kelamin' => 'L', 'kelas_id' => $kelas->id]);

        $this->surat = SuratPanggilan::create([
            'nomor_surat' => 'SP/001/2026',
            'siswa_id' => $siswa->id,
            'konselor_id' => $this->konselorA->id,
            'perihal' => 'Pemanggilan orang tua',
            'tanggal_surat' => now(),
            'status' => 'belum_dikirim',
        ]);
    }

    public function test_guru_bk_tidak_bisa_mengunduh_surat_panggilan_milik_konselor_lain(): void
    {
        $guruBkLain = User::factory()->create(['konselor_id' => $this->konselorB->id]);
        $this->actingAs($guruBkLain);

        $response = $this->get(route('surat-panggilan.pdf', $this->surat));

        $response->assertForbidden();
    }

    public function test_guru_bk_pemilik_bisa_mengunduh_surat_panggilan_miliknya(): void
    {
        $guruBkPemilik = User::factory()->create(['konselor_id' => $this->konselorA->id]);
        $this->actingAs($guruBkPemilik);

        $response = $this->get(route('surat-panggilan.pdf', $this->surat));

        $response->assertOk();
    }

    public function test_admin_tanpa_konselor_id_bisa_mengunduh_surat_panggilan_siapa_saja(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);

        $admin = User::factory()->create(['konselor_id' => null]);
        $admin->assignRole('Admin');
        $this->actingAs($admin);

        $response = $this->get(route('surat-panggilan.pdf', $this->surat));

        $response->assertOk();
    }
}
