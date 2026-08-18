<?php

namespace Tests\Feature;

use App\Filament\Pages\Dashboard;
use App\Filament\Resources\KategoriMasalahs\Pages\CreateKategoriMasalah;
use App\Filament\Resources\Kelas\Pages\CreateKelas;
use App\Filament\Resources\Kelas\Pages\ListKelas;
use App\Filament\Resources\Konselors\Pages\CreateKonselor;
use App\Filament\Resources\Konselors\Pages\ListKonselors;
use App\Filament\Resources\Pelanggarans\Pages\CreatePelanggaran;
use App\Filament\Resources\SesiKonselings\Pages\CreateSesiKonseling;
use App\Filament\Resources\Siswas\Pages\CreateSiswa;
use App\Filament\Resources\Siswas\Pages\ListSiswas;
use App\Filament\Resources\Siswas\Pages\ViewSiswa;
use App\Filament\Resources\Siswas\RelationManagers\SesiKonselingsRelationManager;
use App\Filament\Resources\SuratPanggilans\Pages\CreateSuratPanggilan;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Models\KategoriMasalah;
use App\Models\Kelas;
use App\Models\Konselor;
use App\Models\Pelanggaran;
use App\Models\PengajuanKonseling;
use App\Models\SesiKonseling;
use App\Models\Siswa;
use App\Models\SuratPanggilan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminResourcesSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
    }

    public function test_create_kelas(): void
    {
        Livewire::test(CreateKelas::class)
            ->fillForm([
                'nama_kelas' => 'X-A',
                'tingkat' => 'X',
                'wali_kelas' => 'Pak Amir',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('kelas', ['nama_kelas' => 'X-A']);
    }

    public function test_create_konselor(): void
    {
        Livewire::test(CreateKonselor::class)
            ->fillForm([
                'nama' => 'Bu Siti',
                'nip' => '123456',
                'no_hp' => '0812',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('konselors', ['nama' => 'Bu Siti']);
    }

    public function test_create_siswa(): void
    {
        $kelas = Kelas::create(['nama_kelas' => 'X-A', 'tingkat' => 'X', 'wali_kelas' => 'Pak Amir']);

        Livewire::test(CreateSiswa::class)
            ->fillForm([
                'nama' => 'Budi Tester',
                'nisn' => '1234567890',
                'jenis_kelamin' => 'L',
                'kelas_id' => $kelas->id,
                'nama_ortu' => 'Bapak Tester',
                'no_hp_ortu' => '0812',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('siswas', ['nama' => 'Budi Tester']);
    }

    public function test_reset_password_siswa_mengembalikan_password_ke_nisn_dan_memaksa_ganti_password(): void
    {
        $siswa = Siswa::factory()->create(['nisn' => '1234567890', 'must_change_password' => false]);

        Livewire::test(ListSiswas::class)
            ->callTableAction('resetPassword', $siswa)
            ->assertHasNoTableActionErrors();

        $siswa->refresh();

        $this->assertTrue($siswa->must_change_password);
        $this->assertTrue(Hash::check('1234567890', $siswa->password));
    }

    public function test_edit_sesi_konseling_dengan_kategori_yang_sudah_dihapus_tetap_bisa_disimpan(): void
    {
        $kelas = Kelas::create(['nama_kelas' => 'X-A', 'tingkat' => 'X', 'wali_kelas' => 'Pak Amir']);
        $siswa = Siswa::create(['nama' => 'Budi Tester', 'nisn' => '1', 'jenis_kelamin' => 'L', 'kelas_id' => $kelas->id]);
        $konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1']);
        $kategori = KategoriMasalah::create(['nama' => 'kategori-lama']);

        $sesi = SesiKonseling::create([
            'siswa_id' => $siswa->id, 'konselor_id' => $konselor->id,
            'jadwal' => now()->addDay(), 'kategori_masalah' => $kategori->nama, 'status' => 'terjadwal',
        ]);

        // Kategori masalahnya dihapus dari data master SETELAH sesi ini
        // dibuat — nilai kategori_masalah di sesi jadi "yatim" (bukan FK,
        // cuma string bebas), sama seperti skenario di
        // SesiKonselingsRelationManager.
        $kategori->delete();

        Livewire::test(\App\Filament\Resources\SesiKonselings\Pages\EditSesiKonseling::class, ['record' => $sesi->id])
            ->assertFormSet(['kategori_masalah' => 'kategori-lama'])
            ->fillForm(['catatan' => 'Catatan diperbarui'])
            ->call('save')
            ->assertHasNoFormErrors();

        $sesi->refresh();
        $this->assertSame('Catatan diperbarui', $sesi->catatan);
        $this->assertSame('kategori-lama', $sesi->kategori_masalah);
    }

    public function test_create_kategori_masalah(): void
    {
        Livewire::test(CreateKategoriMasalah::class)
            ->fillForm([
                'nama' => 'disiplin',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('kategori_masalahs', ['nama' => 'disiplin']);
    }

    public function test_create_sesi_konseling(): void
    {
        $kelas = Kelas::create(['nama_kelas' => 'X-A', 'tingkat' => 'X', 'wali_kelas' => 'Pak Amir']);
        $siswa = Siswa::create(['nama' => 'Budi Tester', 'nisn' => '1', 'jenis_kelamin' => 'L', 'kelas_id' => $kelas->id]);
        $konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1']);
        KategoriMasalah::create(['nama' => 'akademik']);

        Livewire::test(CreateSesiKonseling::class)
            ->fillForm([
                'siswa_id' => $siswa->id,
                'konselor_id' => $konselor->id,
                'jadwal' => now()->addDay()->format('Y-m-d H:i:s'),
                'kategori_masalah' => 'akademik',
                'status' => 'terjadwal',
                'catatan' => 'Catatan awal',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('sesi_konselings', ['siswa_id' => $siswa->id]);
    }

    public function test_create_pelanggaran(): void
    {
        $kelas = Kelas::create(['nama_kelas' => 'X-A', 'tingkat' => 'X', 'wali_kelas' => 'Pak Amir']);
        $siswa = Siswa::create(['nama' => 'Budi Tester', 'nisn' => '1', 'jenis_kelamin' => 'L', 'kelas_id' => $kelas->id]);
        $konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1']);

        Livewire::test(CreatePelanggaran::class)
            ->fillForm([
                'siswa_id' => $siswa->id,
                'konselor_id' => $konselor->id,
                'tanggal_kejadian' => now()->format('Y-m-d'),
                'kategori' => 'ringan',
                'poin_pelanggaran' => 5,
                'status' => 'baru',
                'deskripsi' => 'Terlambat masuk sekolah',
                'tindak_lanjut' => 'Peringatan lisan',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('pelanggarans', ['siswa_id' => $siswa->id]);
    }

    public function test_create_surat_panggilan(): void
    {
        $kelas = Kelas::create(['nama_kelas' => 'X-A', 'tingkat' => 'X', 'wali_kelas' => 'Pak Amir']);
        $siswa = Siswa::create(['nama' => 'Budi Tester', 'nisn' => '1', 'jenis_kelamin' => 'L', 'kelas_id' => $kelas->id]);
        $konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1']);
        $pelanggaran = Pelanggaran::create([
            'siswa_id' => $siswa->id, 'konselor_id' => $konselor->id,
            'tanggal_kejadian' => now(), 'kategori' => 'ringan',
            'deskripsi' => 'test', 'poin_pelanggaran' => 5, 'status' => 'baru',
        ]);

        Livewire::test(CreateSuratPanggilan::class)
            ->fillForm([
                'nomor_surat' => 'SP-001/BK/2026',
                'siswa_id' => $siswa->id,
                'konselor_id' => $konselor->id,
                'pelanggaran_id' => $pelanggaran->id,
                'perihal' => 'Pemanggilan Orang Tua/Wali Terkait Pelanggaran Tata Tertib',
                'keterangan' => 'test',
                'tanggal_surat' => now()->format('Y-m-d'),
                'status' => 'belum_dikirim',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('surat_panggilans', ['nomor_surat' => 'SP-001/BK/2026']);
    }

    public function test_surat_panggilan_cetak_pdf_route_menghasilkan_pdf(): void
    {
        $kelas = Kelas::create(['nama_kelas' => 'X-A', 'tingkat' => 'X', 'wali_kelas' => 'Pak Amir']);
        $siswa = Siswa::create(['nama' => 'Budi Tester', 'nisn' => '1', 'jenis_kelamin' => 'L', 'kelas_id' => $kelas->id]);
        $konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1']);
        $surat = SuratPanggilan::create([
            'nomor_surat' => 'SP-001/BK/2026', 'siswa_id' => $siswa->id, 'konselor_id' => $konselor->id,
            'perihal' => 'Pemanggilan Orang Tua/Wali', 'tanggal_surat' => now(), 'status' => 'belum_dikirim',
        ]);

        $response = $this->get(route('surat-panggilan.pdf', $surat));

        $response->assertOk();
        $this->assertSame('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_pelanggaran_buat_surat_panggilan_action_membuat_record_terhubung(): void
    {
        $kelas = Kelas::create(['nama_kelas' => 'X-A', 'tingkat' => 'X', 'wali_kelas' => 'Pak Amir']);
        $siswa = Siswa::create(['nama' => 'Budi Tester', 'nisn' => '1', 'jenis_kelamin' => 'L', 'kelas_id' => $kelas->id]);
        $konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1']);
        $pelanggaran = Pelanggaran::create([
            'siswa_id' => $siswa->id, 'konselor_id' => $konselor->id,
            'tanggal_kejadian' => now(), 'kategori' => 'ringan',
            'deskripsi' => 'test', 'poin_pelanggaran' => 5, 'status' => 'baru',
        ]);

        Livewire::test(\App\Filament\Resources\Pelanggarans\Pages\ListPelanggarans::class)
            ->callTableAction('buatSuratPanggilan', $pelanggaran);

        $this->assertSame(1, SuratPanggilan::where('pelanggaran_id', $pelanggaran->id)->count());
    }

    public function test_create_pengguna_dengan_role_dan_konselor(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);
        $role = Role::where('name', 'Guru BK')->first();
        $konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1']);

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Guru BK Baru',
                'email' => 'gurubaru@konseling.test',
                'password' => 'password123',
                'roles' => [$role->id],
                'konselor_id' => $konselor->id,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $user = User::where('email', 'gurubaru@konseling.test')->first();

        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('Guru BK'));
        $this->assertSame($konselor->id, $user->konselor_id);
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    public function test_guru_bk_tidak_bisa_akses_halaman_pengguna(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);
        $guruBk = User::factory()->create();
        $guruBk->assignRole('Guru BK');

        $this->actingAs($guruBk)
            ->get(\App\Filament\Resources\Users\UserResource::getUrl('index'))
            ->assertForbidden();
    }

    public function test_guru_bk_bisa_melihat_daftar_konselor_tapi_tidak_bisa_membuat_atau_menghapus(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);
        $guruBk = User::factory()->create();
        $guruBk->assignRole('Guru BK');
        $konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1']);

        $this->actingAs($guruBk)
            ->get(\App\Filament\Resources\Konselors\KonselorResource::getUrl('index'))
            ->assertOk();

        $this->actingAs($guruBk)
            ->get(\App\Filament\Resources\Konselors\KonselorResource::getUrl('create'))
            ->assertForbidden();

        $this->actingAs($guruBk)
            ->get(\App\Filament\Resources\Konselors\KonselorResource::getUrl('edit', ['record' => $konselor]))
            ->assertForbidden();

        // Tombol Edit di tabel dan aksi bulk Delete otorisasinya lewat jalur
        // terpisah (getEditAuthorizationResponse/getDeleteAnyAuthorizationResponse),
        // bukan lewat canEdit()/canDeleteAny() — jadi dicek eksplisit di sini
        // supaya keduanya tetap ketat kalau resource ini diubah lagi nanti.
        Livewire::actingAs($guruBk)
            ->test(ListKonselors::class)
            ->assertTableActionHidden('edit', $konselor)
            ->assertTableBulkActionHidden('delete');
    }

    public function test_guru_bk_bisa_mengedit_profil_konselor_miliknya_sendiri_tapi_bukan_konselor_lain(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);
        $konselorSendiri = Konselor::create(['nama' => 'Bu Ani', 'nip' => '1', 'no_hp' => '1']);
        $konselorLain = Konselor::create(['nama' => 'Bu Siti', 'nip' => '2', 'no_hp' => '2']);
        $guruBk = User::factory()->create(['konselor_id' => $konselorSendiri->id]);
        $guruBk->assignRole('Guru BK');

        $this->actingAs($guruBk)
            ->get(\App\Filament\Resources\Konselors\KonselorResource::getUrl('edit', ['record' => $konselorSendiri]))
            ->assertOk();

        $this->actingAs($guruBk)
            ->get(\App\Filament\Resources\Konselors\KonselorResource::getUrl('edit', ['record' => $konselorLain]))
            ->assertForbidden();

        Livewire::actingAs($guruBk)
            ->test(ListKonselors::class)
            ->assertTableActionVisible('edit', $konselorSendiri)
            ->assertTableActionHidden('edit', $konselorLain)
            ->assertTableBulkActionHidden('delete');

        Livewire::actingAs($guruBk)
            ->test(\App\Filament\Resources\Konselors\Pages\EditKonselor::class, ['record' => $konselorSendiri->getKey()])
            ->fillForm(['no_hp' => '0812000000'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('0812000000', $konselorSendiri->fresh()->no_hp);
    }

    public function test_guru_bk_tidak_bisa_ubah_nama_atau_nip_konselor_miliknya_sendiri(): void
    {
        // Guru BK boleh edit profil sendiri (foto/no. HP/jadwal piket), tapi
        // identitas resmi (nama, NIP) tetap Admin-only — field-nya harus
        // disabled(), bukan cuma dikira aman lewat authorization record-level.
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);
        $konselor = Konselor::create(['nama' => 'Bu Ani', 'nip' => '111', 'no_hp' => '1']);
        $guruBk = User::factory()->create(['konselor_id' => $konselor->id]);
        $guruBk->assignRole('Guru BK');

        Livewire::actingAs($guruBk)
            ->test(\App\Filament\Resources\Konselors\Pages\EditKonselor::class, ['record' => $konselor->getKey()])
            ->fillForm(['nama' => 'Nama Diubah Paksa', 'nip' => '999'])
            ->call('save')
            ->assertHasNoFormErrors();

        $konselor->refresh();
        $this->assertSame('Bu Ani', $konselor->nama);
        $this->assertSame('111', $konselor->nip);
    }

    public function test_guru_bk_bisa_melihat_daftar_kelas_tapi_tidak_bisa_membuat_atau_menghapus(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);
        $guruBk = User::factory()->create();
        $guruBk->assignRole('Guru BK');
        $kelas = Kelas::create(['nama_kelas' => 'X-A', 'tingkat' => 'X', 'wali_kelas' => 'Pak Amir']);

        $this->actingAs($guruBk)
            ->get(\App\Filament\Resources\Kelas\KelasResource::getUrl('index'))
            ->assertOk();

        $this->actingAs($guruBk)
            ->get(\App\Filament\Resources\Kelas\KelasResource::getUrl('create'))
            ->assertForbidden();

        $this->actingAs($guruBk)
            ->get(\App\Filament\Resources\Kelas\KelasResource::getUrl('edit', ['record' => $kelas]))
            ->assertForbidden();

        Livewire::actingAs($guruBk)
            ->test(ListKelas::class)
            ->assertTableActionHidden('edit', $kelas)
            ->assertTableBulkActionHidden('delete');
    }

    public function test_guru_bk_bisa_melihat_daftar_siswa_tapi_tidak_bisa_membuat_atau_menghapus(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);
        $konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1']);
        $guruBk = User::factory()->create(['konselor_id' => $konselor->id]);
        $guruBk->assignRole('Guru BK');
        $kelas = Kelas::create(['nama_kelas' => 'X-A', 'tingkat' => 'X', 'wali_kelas' => 'Pak Amir']);
        $siswa = Siswa::create(['nama' => 'Budi Tester', 'nisn' => '1', 'jenis_kelamin' => 'L', 'kelas_id' => $kelas->id]);
        // Siswa harus berada dalam cakupan konselor ini agar record-nya terlihat
        // (bukan 404 karena scoping), sehingga benar-benar menguji canEdit.
        SesiKonseling::create([
            'siswa_id' => $siswa->id, 'konselor_id' => $konselor->id,
            'jadwal' => now()->addDay(), 'kategori_masalah' => 'akademik', 'status' => 'terjadwal',
        ]);

        $this->actingAs($guruBk)
            ->get(\App\Filament\Resources\Siswas\SiswaResource::getUrl('index'))
            ->assertOk();

        $this->actingAs($guruBk)
            ->get(\App\Filament\Resources\Siswas\SiswaResource::getUrl('create'))
            ->assertForbidden();

        $this->actingAs($guruBk)
            ->get(\App\Filament\Resources\Siswas\SiswaResource::getUrl('edit', ['record' => $siswa]))
            ->assertForbidden();

        Livewire::actingAs($guruBk)
            ->test(ListSiswas::class)
            ->assertTableActionHidden('edit', $siswa)
            ->assertTableBulkActionHidden('delete');

        // Guru BK tetap harus bisa membuka profil siswa (read-only) untuk lihat
        // riwayat konseling/pelanggarannya, walau tidak boleh mengedit biodata.
        $this->actingAs($guruBk)
            ->get(\App\Filament\Resources\Siswas\SiswaResource::getUrl('view', ['record' => $siswa]))
            ->assertOk()
            ->assertSee('Budi Tester');

        // Filament menjadikan relation manager read-only secara default di
        // halaman View — sengaja dibiarkan begitu: Sesi Konseling harusnya
        // muncul dari Pengajuan Konseling yang ditindaklanjuti, bukan dibuat
        // bebas dari profil siswa.
        Livewire::actingAs($guruBk)
            ->test(SesiKonselingsRelationManager::class, [
                'ownerRecord' => $siswa,
                'pageClass' => ViewSiswa::class,
            ])
            ->assertTableActionHidden('create');
    }

    public function test_guru_bk_bisa_reset_password_siswa_yang_ditanganinya(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);
        $konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1']);
        $guruBk = User::factory()->create(['konselor_id' => $konselor->id]);
        $guruBk->assignRole('Guru BK');
        $kelas = Kelas::create(['nama_kelas' => 'X-A', 'tingkat' => 'X', 'wali_kelas' => 'Pak Amir']);
        $siswa = Siswa::create([
            'nama' => 'Budi Tester', 'nisn' => '1234567890', 'jenis_kelamin' => 'L',
            'kelas_id' => $kelas->id, 'must_change_password' => false,
        ]);
        SesiKonseling::create([
            'siswa_id' => $siswa->id, 'konselor_id' => $konselor->id,
            'jadwal' => now()->addDay(), 'kategori_masalah' => 'akademik', 'status' => 'terjadwal',
        ]);

        Livewire::actingAs($guruBk)
            ->test(ListSiswas::class)
            ->assertTableActionVisible('resetPassword', $siswa)
            ->callTableAction('resetPassword', $siswa)
            ->assertHasNoTableActionErrors();

        $siswa->refresh();

        $this->assertTrue($siswa->must_change_password);
        $this->assertTrue(Hash::check('1234567890', $siswa->password));
    }

    public function test_dashboard_tidak_menampilkan_widget_info_filament(): void
    {
        Livewire::test(Dashboard::class)->assertSuccessful();

        $this->get(route('filament.admin.pages.dashboard'))
            ->assertOk()
            ->assertDontSee('Filament v');
    }

    public function test_dashboard_menampilkan_pengajuan_perlu_ditindaklanjuti(): void
    {
        PengajuanKonseling::create([
            'nama' => 'Budi Tester',
            'kategori_masalah' => 'akademik',
            'keluhan' => 'Butuh bantuan',
            'kontak_wa' => '081200000000',
            'status' => 'baru',
        ]);

        Livewire::test(\App\Filament\Widgets\PengajuanPerluTindakLanjutWidget::class)
            ->assertCanSeeTableRecords(PengajuanKonseling::where('status', 'baru')->get());
    }
}
