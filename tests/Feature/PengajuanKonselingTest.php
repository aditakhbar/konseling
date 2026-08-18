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
use Illuminate\Support\Facades\Auth;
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

    public function test_centang_ingat_saya_membuat_login_siswa_persisten(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);

        $response = $this->post(route('login.submit'), [
            'nisn' => $siswa->nisn,
            'password' => $siswa->nisn,
            'remember' => '1',
        ]);

        $response->assertRedirect(route('layanan'));
        $response->assertCookie(Auth::guard('siswa')->getRecallerName());
        $this->assertNotNull($siswa->fresh()->remember_token);
    }

    public function test_tanpa_ingat_saya_tidak_ada_cookie_remember_yang_dibuat(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);

        $response = $this->post(route('login.submit'), [
            'nisn' => $siswa->nisn,
            'password' => $siswa->nisn,
        ]);

        $response->assertRedirect(route('layanan'));
        $response->assertCookieMissing(Auth::guard('siswa')->getRecallerName());
        $this->assertNull($siswa->fresh()->remember_token);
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
            ->assertRedirect(route('layanan'));

        $this->assertFalse($siswa->refresh()->must_change_password);

        $this->actingAs($siswa, 'siswa')
            ->get(route('layanan'))
            ->assertOk();
    }

    public function test_ganti_password_wajib_pertama_kali_tidak_perlu_password_saat_ini(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => true]);

        // Form ganti password wajib tidak menampilkan field "Password Saat Ini".
        $this->actingAs($siswa, 'siswa')
            ->get(route('password.edit'))
            ->assertOk()
            ->assertDontSee('Password Saat Ini');

        $this->actingAs($siswa, 'siswa')
            ->put(route('password.update'), [
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
            ])
            ->assertRedirect(route('layanan'));

        $this->assertFalse($siswa->refresh()->must_change_password);
    }

    public function test_ganti_password_sukarela_tetap_wajib_password_saat_ini(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);

        // Form ganti password sukarela tetap menampilkan field "Password Saat Ini".
        $this->actingAs($siswa, 'siswa')
            ->get(route('password.edit'))
            ->assertOk()
            ->assertSee('Password Saat Ini');

        $this->actingAs($siswa, 'siswa')
            ->put(route('password.update'), [
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
            ])
            ->assertSessionHasErrors('password_saat_ini');

        $this->actingAs($siswa, 'siswa')
            ->put(route('password.update'), [
                'password_saat_ini' => 'password-yang-salah',
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
            ])
            ->assertSessionHasErrors('password_saat_ini');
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

    public function test_tindak_lanjuti_tidak_membuat_sesi_ganda_saat_direbut_konselor_lain_lebih_dulu(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $konselorLain = Konselor::create(['nama' => 'Konselor Lain', 'nip' => '2', 'no_hp' => '2']);
        $kelas = Kelas::create(['nama_kelas' => 'X-A', 'tingkat' => 'X', 'wali_kelas' => 'Pak Amir']);
        $pengajuan = PengajuanKonseling::create([
            'nama' => 'Budi Tester',
            'nisn' => '1234567890',
            'kelas' => 'X-A',
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Butuh bantuan',
            'kontak_wa' => '081200000000',
            'status' => 'baru',
        ]);

        $component = Livewire::actingAs($admin)
            ->test(ListPengajuanKonselings::class)
            ->mountTableAction('tindakLanjuti', $pengajuan);

        // Selagi form terbuka di browser admin ini, konselor lain (di tab/
        // perangkat lain) lebih dulu menindaklanjuti pengajuan yang sama.
        $sesiDuluan = SesiKonseling::create([
            'siswa_id' => Siswa::factory()->create(['must_change_password' => false])->id,
            'konselor_id' => $konselorLain->id,
            'jadwal' => now()->addDay(),
            'kategori_masalah' => 'akademik',
            'status' => 'terjadwal',
        ]);
        $pengajuan->update(['status' => 'ditindaklanjuti', 'sesi_konseling_id' => $sesiDuluan->id]);

        $component
            ->setTableActionData([
                'siswa_nama' => $pengajuan->nama,
                'siswa_nisn' => $pengajuan->nisn,
                'siswa_jenis_kelamin' => 'L',
                'siswa_kelas_id' => $kelas->id,
                'konselor_id' => $konselorLain->id,
                'jadwal' => now()->addDay()->format('Y-m-d H:i:s'),
            ])
            ->callMountedTableAction();

        $this->assertSame(1, SesiKonseling::count());
        $this->assertSame($sesiDuluan->id, $pengajuan->fresh()->sesi_konseling_id);
    }

    public function test_siswa_terdaftar_tidak_bisa_dialihkan_ke_siswa_lain_kalau_pengajuan_sudah_terhubung_akun_login(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $siswaAsli = Siswa::factory()->create(['must_change_password' => false]);
        $siswaLain = Siswa::factory()->create(['must_change_password' => false]);
        $konselor = Konselor::factory()->create();

        // Pengajuan ini dikirim lewat form publik oleh siswa yang sedang
        // login, jadi siswa_id sudah pasti terisi sejak awal.
        $pengajuan = PengajuanKonseling::create([
            'nama' => $siswaAsli->nama,
            'nisn' => $siswaAsli->nisn,
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Butuh bantuan',
            'kontak_wa' => '081200000000',
            'status' => 'baru',
            'siswa_id' => $siswaAsli->id,
        ]);

        Livewire::actingAs($admin)
            ->test(ListPengajuanKonselings::class)
            ->mountTableAction('tindakLanjuti', $pengajuan)
            ->assertTableActionDataSet(['siswa_id' => $siswaAsli->id])
            // Simulasikan request yang dimanipulasi: coba kirim siswa_id
            // milik siswa lain meski field-nya terkunci di UI.
            ->setTableActionData([
                'siswa_id' => $siswaLain->id,
                'konselor_id' => $konselor->id,
                'jadwal' => now()->addDay()->format('Y-m-d H:i:s'),
            ])
            ->callMountedTableAction()
            ->assertHasNoTableActionErrors();

        $sesi = SesiKonseling::first();

        $this->assertSame($siswaAsli->id, $sesi->siswa_id);
        $this->assertSame($siswaAsli->id, $pengajuan->fresh()->siswa_id);
    }

    public function test_tindak_lanjuti_menolak_nisn_siswa_baru_yang_sudah_dipakai(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $siswaLama = Siswa::factory()->create(['nisn' => '1111111111', 'must_change_password' => false]);
        $kelas = Kelas::create(['nama_kelas' => 'X-A', 'tingkat' => 'X', 'wali_kelas' => 'Pak Amir']);
        $konselor = Konselor::factory()->create();

        $pengajuan = PengajuanKonseling::create([
            'nama' => 'Siswa Belum Terdaftar',
            'nisn' => '1111111111',
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Butuh bantuan',
            'kontak_wa' => '081200000000',
            'status' => 'baru',
        ]);

        Livewire::actingAs($admin)
            ->test(ListPengajuanKonselings::class)
            ->mountTableAction('tindakLanjuti', $pengajuan)
            ->setTableActionData([
                'siswa_id' => null,
                'siswa_nama' => 'Siswa Belum Terdaftar',
                'siswa_nisn' => $siswaLama->nisn, // NISN bentrok dengan siswa lain
                'siswa_jenis_kelamin' => 'L',
                'siswa_kelas_id' => $kelas->id,
                'konselor_id' => $konselor->id,
                'jadwal' => now()->addDay()->format('Y-m-d H:i:s'),
            ])
            ->callMountedTableAction()
            ->assertHasTableActionErrors(['siswa_nisn' => 'unique']);

        $this->assertSame(1, Siswa::count());
        $this->assertSame(0, SesiKonseling::count());
        $this->assertSame('baru', $pengajuan->fresh()->status);
    }

    public function test_tindak_lanjuti_otomatis_memilih_kelas_yang_cocok_dengan_teks_pengajuan(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $kelas = Kelas::create(['nama_kelas' => 'X-B', 'tingkat' => 'X', 'wali_kelas' => 'Bu Sari']);

        // Pengajuan dari siswa yang belum terdaftar (siswa_id kosong), tapi
        // teks 'kelas' yang dikirim kebetulan cocok persis dengan salah satu
        // kelas yang sudah ada di Data Master.
        $pengajuan = PengajuanKonseling::create([
            'nama' => 'Ulya Rahayu',
            'kelas' => 'X-B',
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Butuh bantuan',
            'kontak_wa' => '081200000000',
            'status' => 'diproses',
        ]);

        Livewire::actingAs($admin)
            ->test(ListPengajuanKonselings::class)
            ->mountTableAction('tindakLanjuti', $pengajuan)
            ->assertTableActionDataSet([
                'siswa_kelas_id' => $kelas->id,
            ]);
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
        $konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1']);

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

    public function test_pengajuan_kembali_ke_status_baru_saat_sesi_konseling_terkait_dihapus(): void
    {
        $konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1']);
        $siswa = Siswa::factory()->create(['must_change_password' => false]);
        $sesi = SesiKonseling::create([
            'siswa_id' => $siswa->id,
            'konselor_id' => $konselor->id,
            'jadwal' => now()->addDay(),
            'kategori_masalah' => 'akademik',
            'status' => 'terjadwal',
        ]);
        $pengajuan = PengajuanKonseling::create([
            'nama' => 'Budi Tester',
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Butuh bantuan',
            'kontak_wa' => '081200000000',
            'status' => 'ditindaklanjuti',
            'siswa_id' => $siswa->id,
            'sesi_konseling_id' => $sesi->id,
        ]);

        $sesi->delete();

        $pengajuan->refresh();

        $this->assertSame('baru', $pengajuan->status);
        $this->assertNull($pengajuan->sesi_konseling_id);
    }

    public function test_pengajuan_kembali_ke_status_baru_saat_siswa_sesi_konseling_diganti(): void
    {
        // Kalau siswa_id sesi diedit (bukan dihapus), pengajuan yang masih
        // tertaut ke sesi itu harus ikut dilepas juga — kalau tidak, portal
        // riwayat pengajuan siswa lama akan menampilkan catatan konselor
        // milik siswa baru yang sekarang punya sesi itu (bocor privasi).
        $konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1']);
        $siswaLama = Siswa::factory()->create(['must_change_password' => false]);
        $siswaBaru = Siswa::factory()->create(['must_change_password' => false]);
        $sesi = SesiKonseling::create([
            'siswa_id' => $siswaLama->id,
            'konselor_id' => $konselor->id,
            'jadwal' => now()->addDay(),
            'kategori_masalah' => 'akademik',
            'status' => 'terjadwal',
        ]);
        $pengajuan = PengajuanKonseling::create([
            'nama' => 'Budi Tester',
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Butuh bantuan',
            'kontak_wa' => '081200000000',
            'status' => 'ditindaklanjuti',
            'siswa_id' => $siswaLama->id,
            'sesi_konseling_id' => $sesi->id,
        ]);

        $sesi->update(['siswa_id' => $siswaBaru->id]);

        $pengajuan->refresh();

        $this->assertSame('baru', $pengajuan->status);
        $this->assertNull($pengajuan->sesi_konseling_id);
    }

    public function test_pengajuan_kembali_ke_status_baru_saat_konselor_dihapus_cascade_ke_sesi(): void
    {
        $konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1']);
        $siswa = Siswa::factory()->create(['must_change_password' => false]);
        $sesi = SesiKonseling::create([
            'siswa_id' => $siswa->id,
            'konselor_id' => $konselor->id,
            'jadwal' => now()->addDay(),
            'kategori_masalah' => 'akademik',
            'status' => 'terjadwal',
        ]);
        $pengajuan = PengajuanKonseling::create([
            'nama' => 'Budi Tester',
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Butuh bantuan',
            'kontak_wa' => '081200000000',
            'status' => 'ditindaklanjuti',
            'siswa_id' => $siswa->id,
            'sesi_konseling_id' => $sesi->id,
        ]);

        // Menghapus Konselor cascade-delete ke SesiKonseling miliknya lewat
        // foreign key di database, bukan lewat event Eloquent SesiKonseling.
        $konselor->delete();

        $pengajuan->refresh();

        $this->assertSame('baru', $pengajuan->status);
        $this->assertNull($pengajuan->sesi_konseling_id);
        $this->assertSame(0, SesiKonseling::count());
    }

    public function test_pengajuan_kembali_ke_status_baru_saat_siswa_dihapus_cascade_ke_sesi(): void
    {
        $konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1']);
        $siswa = Siswa::factory()->create(['must_change_password' => false]);
        $sesi = SesiKonseling::create([
            'siswa_id' => $siswa->id,
            'konselor_id' => $konselor->id,
            'jadwal' => now()->addDay(),
            'kategori_masalah' => 'akademik',
            'status' => 'terjadwal',
        ]);
        $pengajuan = PengajuanKonseling::create([
            'nama' => 'Budi Tester',
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Butuh bantuan',
            'kontak_wa' => '081200000000',
            'status' => 'ditindaklanjuti',
            'siswa_id' => $siswa->id,
            'sesi_konseling_id' => $sesi->id,
        ]);

        // Menghapus Siswa cascade-delete ke SesiKonseling miliknya lewat
        // foreign key di database, bukan lewat event Eloquent SesiKonseling.
        $siswa->delete();

        $pengajuan->refresh();

        $this->assertSame('baru', $pengajuan->status);
        $this->assertNull($pengajuan->sesi_konseling_id);
        $this->assertSame(0, SesiKonseling::count());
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

    public function test_tolak_tidak_menimpa_pengajuan_yang_sudah_ditindaklanjuti_pihak_lain(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $konselorLain = Konselor::create(['nama' => 'Konselor Lain', 'nip' => '2', 'no_hp' => '2']);
        $pengajuan = PengajuanKonseling::create([
            'nama' => 'Budi Tester',
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Keluhan test',
            'kontak_wa' => '081200000000',
            'status' => 'baru',
        ]);

        $component = Livewire::actingAs($admin)
            ->test(ListPengajuanKonselings::class)
            ->mountTableAction('tolak', $pengajuan);

        // Selagi dialog "Tolak" terbuka di browser admin ini, konselor lain
        // (di tab/perangkat lain) lebih dulu menindaklanjuti pengajuan yang
        // sama sampai dapat sesi_konseling_id.
        $sesiDuluan = SesiKonseling::create([
            'siswa_id' => Siswa::factory()->create(['must_change_password' => false])->id,
            'konselor_id' => $konselorLain->id,
            'jadwal' => now()->addDay(),
            'kategori_masalah' => 'akademik',
            'status' => 'terjadwal',
        ]);
        $pengajuan->update(['status' => 'ditindaklanjuti', 'sesi_konseling_id' => $sesiDuluan->id]);

        $component
            ->setTableActionData(['catatan_admin' => 'Sudah ditangani wali kelas.'])
            ->callMountedTableAction();

        $pengajuan->refresh();

        $this->assertSame('ditindaklanjuti', $pengajuan->status);
        $this->assertSame($sesiDuluan->id, $pengajuan->sesi_konseling_id);
        $this->assertNull($pengajuan->catatan_admin);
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
