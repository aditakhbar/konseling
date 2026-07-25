<?php

namespace Tests\Feature;

use App\Filament\Resources\PengajuanKonselings\Pages\ListPengajuanKonselings;
use App\Filament\Resources\PengajuanKonselings\PengajuanKonselingResource;
use App\Models\Kelas;
use App\Models\KategoriMasalah;
use App\Models\Konselor;
use App\Models\PengajuanKonseling;
use App\Models\SesiKonseling;
use App\Models\Siswa;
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
        $siswa = Siswa::factory()->create(['nama' => 'Budi Tester', 'must_change_password' => false]);

        $response = $this->actingAs($siswa, 'siswa')->post(route('layanan.simpan'), [
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Kesulitan mengikuti pelajaran matematika',
            'kontak_wa' => '081200000000',
        ]);

        $response->assertRedirect(route('layanan'));

        $this->assertDatabaseHas('pengajuan_konselings', [
            'nama' => 'Budi Tester',
            'siswa_id' => $siswa->id,
            'status' => 'baru',
        ]);
    }

    public function test_layanan_tidak_bisa_diakses_tanpa_login(): void
    {
        $this->get(route('layanan'))->assertRedirect(route('login'));
    }

    public function test_siswa_dengan_password_default_dipaksa_ganti_password(): void
    {
        $siswa = Siswa::factory()->create();

        $this->assertTrue($siswa->must_change_password);

        $this->actingAs($siswa, 'siswa')
            ->get(route('layanan'))
            ->assertRedirect(route('password.edit'));
    }

    public function test_ganti_password_menonaktifkan_paksaan_ganti_password(): void
    {
        $siswa = Siswa::factory()->create();

        $this->actingAs($siswa, 'siswa')
            ->put(route('password.update'), [
                'password_saat_ini' => $siswa->nisn,
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
            ])
            ->assertRedirect();

        $this->assertFalse($siswa->refresh()->must_change_password);

        $this->actingAs($siswa, 'siswa')
            ->get(route('layanan'))
            ->assertOk();
    }

    public function test_rate_limit_membatasi_pengiriman_berulang(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);

        $payload = [
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Keluhan test',
            'kontak_wa' => '081200000000',
        ];

        for ($i = 0; $i < 5; $i++) {
            $this->actingAs($siswa, 'siswa')->post(route('layanan.simpan'), $payload)->assertRedirect(route('layanan'));
        }

        $this->actingAs($siswa, 'siswa')->post(route('layanan.simpan'), $payload)->assertStatus(429);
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

    public function test_guru_bk_tindak_lanjuti_otomatis_pakai_konselor_dirinya_sendiri(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);

        $konselor = Konselor::create([
            'nama' => 'Bu Siti',
            'nip' => '123456',
            'no_hp' => '0812',
            'bidang_keahlian' => 'Umum',
        ]);
        $guruBk = User::factory()->create(['konselor_id' => $konselor->id]);
        $guruBk->assignRole('Guru BK');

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

        Livewire::actingAs($guruBk)
            ->test(ListPengajuanKonselings::class)
            ->mountTableAction('tindakLanjuti', $pengajuan)
            ->assertTableActionDataSet(['konselor_id' => $konselor->id])
            ->setTableActionData([
                'siswa_nama' => $pengajuan->nama,
                'siswa_nisn' => $pengajuan->nisn,
                'siswa_jenis_kelamin' => 'L',
                'siswa_kelas_id' => $kelas->id,
                'jadwal' => now()->addDay()->format('Y-m-d H:i:s'),
            ])
            ->callMountedTableAction()
            ->assertHasNoTableActionErrors();

        $pengajuan->refresh();

        $this->assertSame($konselor->id, SesiKonseling::first()->konselor_id);
    }

    public function test_action_tindak_lanjuti_otomatis_memilih_siswa_yang_sudah_terdaftar(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $siswa = Siswa::factory()->create(['must_change_password' => false]);
        $pengajuan = PengajuanKonseling::create([
            'nama' => $siswa->nama,
            'nisn' => $siswa->nisn,
            'siswa_id' => $siswa->id,
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Keluhan test',
            'kontak_wa' => '081200000000',
            'status' => 'baru',
        ]);

        Livewire::actingAs($admin)
            ->test(ListPengajuanKonselings::class)
            ->mountTableAction('tindakLanjuti', $pengajuan)
            ->assertTableActionDataSet([
                'siswa_id' => $siswa->id,
            ]);
    }

    public function test_riwayat_pengajuan_menampilkan_pengajuan_milik_siswa_sendiri(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);
        $siswaLain = Siswa::factory()->create(['must_change_password' => false]);

        PengajuanKonseling::create([
            'nama' => $siswa->nama,
            'nisn' => $siswa->nisn,
            'siswa_id' => $siswa->id,
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Keluhan milik siswa ini',
            'kontak_wa' => '081200000000',
            'status' => 'baru',
        ]);

        PengajuanKonseling::create([
            'nama' => $siswaLain->nama,
            'nisn' => $siswaLain->nisn,
            'siswa_id' => $siswaLain->id,
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Keluhan milik siswa lain',
            'kontak_wa' => '081200000001',
            'status' => 'baru',
        ]);

        $this->actingAs($siswa, 'siswa')
            ->get(route('riwayat-pengajuan'))
            ->assertOk()
            ->assertSee('Keluhan milik siswa ini')
            ->assertDontSee('Keluhan milik siswa lain');
    }

    public function test_riwayat_pengajuan_menampilkan_catatan_guru_bk_dari_sesi_konseling(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);
        $konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1', 'bidang_keahlian' => 'Umum']);

        $sesi = SesiKonseling::create([
            'siswa_id' => $siswa->id,
            'konselor_id' => $konselor->id,
            'jadwal' => now()->addDay(),
            'kategori_masalah' => 'akademik',
            'status' => 'terjadwal',
            'catatan' => 'Silakan datang ke ruang BK jam istirahat.',
        ]);

        PengajuanKonseling::create([
            'nama' => $siswa->nama,
            'siswa_id' => $siswa->id,
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Keluhan test',
            'kontak_wa' => '081200000000',
            'status' => 'ditindaklanjuti',
            'sesi_konseling_id' => $sesi->id,
        ]);

        $this->actingAs($siswa, 'siswa')
            ->get(route('riwayat-pengajuan'))
            ->assertOk()
            ->assertSee('Silakan datang ke ruang BK jam istirahat.');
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

    public function test_pengajuan_baru_tidak_dianggap_belum_dibaca_oleh_pembuatnya(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);

        $this->actingAs($siswa, 'siswa')->post(route('layanan.simpan'), [
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Keluhan test',
            'kontak_wa' => '081200000000',
        ]);

        $this->assertSame(0, $siswa->fresh()->unreadPengajuanCount());
    }

    public function test_perubahan_status_oleh_admin_menandai_pengajuan_belum_dibaca_siswa(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $siswa = Siswa::factory()->create(['must_change_password' => false]);
        $pengajuan = PengajuanKonseling::create([
            'nama' => $siswa->nama,
            'siswa_id' => $siswa->id,
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Keluhan test',
            'kontak_wa' => '081200000000',
            'status' => 'baru',
        ]);

        $this->assertSame(0, $siswa->fresh()->unreadPengajuanCount());

        Livewire::actingAs($admin)
            ->test(ListPengajuanKonselings::class)
            ->callTableAction('tolak', $pengajuan, data: [
                'catatan_admin' => 'Sudah ditangani wali kelas.',
            ]);

        $this->assertSame(1, $siswa->fresh()->unreadPengajuanCount());

        $this->actingAs($siswa, 'siswa')
            ->get(route('riwayat-pengajuan'))
            ->assertOk();

        $this->assertSame(0, $siswa->fresh()->unreadPengajuanCount());
    }

    public function test_guru_bk_tidak_bisa_membuat_pengajuan_konseling_manual(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);
        $guruBk = User::factory()->create();
        $guruBk->assignRole('Guru BK');

        $this->assertFalse(PengajuanKonselingResource::canCreate());

        $this->actingAs($guruBk)
            ->get(PengajuanKonselingResource::getUrl('index'))
            ->assertOk()
            ->assertDontSee('New Pengajuan Konseling');
    }

    public function test_pengajuan_konseling_tidak_bisa_diedit_hanya_bisa_dilihat(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $pengajuan = PengajuanKonseling::create([
            'nama' => 'Budi Tester',
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Keluhan rahasia milik Budi',
            'kontak_wa' => '081200000000',
            'status' => 'baru',
        ]);

        $this->assertFalse(PengajuanKonselingResource::canEdit($pengajuan));

        $this->actingAs($admin)
            ->get(PengajuanKonselingResource::getUrl('view', ['record' => $pengajuan]))
            ->assertOk()
            ->assertSee('Keluhan rahasia milik Budi');
    }
}
