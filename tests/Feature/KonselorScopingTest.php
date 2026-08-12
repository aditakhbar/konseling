<?php

namespace Tests\Feature;

use App\Filament\Resources\Pelanggarans\Pages\CreatePelanggaran;
use App\Filament\Resources\Pelanggarans\PelanggaranResource;
use App\Filament\Resources\SesiKonselings\Pages\CreateSesiKonseling;
use App\Filament\Resources\SesiKonselings\SesiKonselingResource;
use App\Filament\Widgets\PengajuanPerluTindakLanjutWidget;
use App\Filament\Widgets\RingkasanStatsWidget;
use App\Models\Kelas;
use App\Models\Konselor;
use App\Models\Pelanggaran;
use App\Models\PengajuanKonseling;
use App\Models\SesiKonseling;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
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

        $this->konselorA = Konselor::create(['nama' => 'Konselor A', 'nip' => '1', 'no_hp' => '1']);
        $this->konselorB = Konselor::create(['nama' => 'Konselor B', 'nip' => '2', 'no_hp' => '2']);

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
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);

        $admin = User::factory()->create(['konselor_id' => null]);
        $admin->assignRole('Admin');
        $this->actingAs($admin);

        $this->assertSame(3, SesiKonselingResource::getEloquentQuery()->count());
    }

    public function test_guru_bk_belum_ditautkan_konselor_tidak_melihat_sesi_konseling_siapapun(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);

        $guruBk = User::factory()->create(['konselor_id' => null]);
        $guruBk->assignRole('Guru BK');
        $this->actingAs($guruBk);

        $this->assertSame(0, SesiKonselingResource::getEloquentQuery()->count());
    }

    public function test_guru_bk_belum_ditautkan_konselor_dapat_error_form_bukan_crash_saat_membuat_sesi(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);

        $guruBk = User::factory()->create(['konselor_id' => null]);
        $guruBk->assignRole('Guru BK');

        Livewire::actingAs($guruBk)
            ->test(CreateSesiKonseling::class)
            ->fillForm([
                'siswa_id' => $this->siswa->id,
                'jadwal' => now()->addDay()->format('Y-m-d H:i:s'),
                'kategori_masalah' => 'akademik',
                'status' => 'terjadwal',
            ])
            ->call('create')
            ->assertHasFormErrors(['konselor_id' => 'required']);

        $this->assertSame(3, SesiKonseling::count());
    }

    public function test_guru_bk_tidak_bisa_menimpakan_pelanggaran_ke_konselor_lain_lewat_form_yang_dimanipulasi(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);

        $guruBk = User::factory()->create(['konselor_id' => $this->konselorA->id]);
        $guruBk->assignRole('Guru BK');

        // Field konselor_id terkunci ke konselorA di UI (->disabled()), tapi
        // fillForm() di sini mensimulasikan request yang dimanipulasi supaya
        // mengirim konselorB — server harus tetap memaksa konselorA.
        Livewire::actingAs($guruBk)
            ->test(CreatePelanggaran::class)
            ->fillForm([
                'siswa_id' => $this->siswa->id,
                'konselor_id' => $this->konselorB->id,
                'tanggal_kejadian' => now()->format('Y-m-d'),
                'kategori' => 'ringan',
                'poin_pelanggaran' => 5,
                'status' => 'baru',
                'deskripsi' => 'Percobaan menimpakan ke konselor lain',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $pelanggaran = Pelanggaran::where('deskripsi', 'Percobaan menimpakan ke konselor lain')->first();

        $this->assertNotNull($pelanggaran);
        $this->assertSame($this->konselorA->id, $pelanggaran->konselor_id);
    }

    public function test_guru_bk_hanya_melihat_pelanggaran_miliknya_sendiri(): void
    {
        $guruBk = User::factory()->create(['konselor_id' => $this->konselorB->id]);
        $this->actingAs($guruBk);

        $this->assertSame(1, PelanggaranResource::getEloquentQuery()->count());
    }

    public function test_admin_tanpa_konselor_id_melihat_semua_pelanggaran(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);

        $admin = User::factory()->create(['konselor_id' => null]);
        $admin->assignRole('Admin');
        $this->actingAs($admin);

        $this->assertSame(2, PelanggaranResource::getEloquentQuery()->count());
    }

    public function test_guru_bk_belum_ditautkan_konselor_tidak_melihat_pelanggaran_siapapun(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);

        $guruBk = User::factory()->create(['konselor_id' => null]);
        $guruBk->assignRole('Guru BK');
        $this->actingAs($guruBk);

        $this->assertSame(0, PelanggaranResource::getEloquentQuery()->count());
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

    public function test_widget_ringkasan_hanya_menghitung_sesi_dan_siswa_milik_konselor_guru_bk(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);

        $guruBk = User::factory()->create(['konselor_id' => $this->konselorA->id]);
        $guruBk->assignRole('Guru BK');
        $this->actingAs($guruBk);

        $stats = $this->getWidgetStatValues();

        $this->assertSame(2, $stats['Sesi Konseling Bulan Ini']);
        $this->assertSame(1, $stats['Total Siswa']);
    }

    public function test_widget_ringkasan_admin_tetap_melihat_semua_sesi_dan_siswa(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);

        $admin = User::factory()->create(['konselor_id' => null]);
        $admin->assignRole('Admin');
        $this->actingAs($admin);

        $stats = $this->getWidgetStatValues();

        $this->assertSame(3, $stats['Sesi Konseling Bulan Ini']);
        $this->assertSame(1, $stats['Total Siswa']);
    }

    public function test_widget_pengajuan_perlu_tindak_lanjut_tidak_menampilkan_pengajuan_konselor_lain(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);

        $sesiKonselorB = SesiKonseling::create([
            'siswa_id' => $this->siswa->id, 'konselor_id' => $this->konselorB->id,
            'jadwal' => now(), 'kategori_masalah' => 'akademik', 'status' => 'terjadwal',
        ]);

        // Pengajuan 'diproses' yang sudah terhubung ke sesi milik konselor B —
        // tidak boleh nongol di widget dashboard konselor A.
        $pengajuanKonselorB = PengajuanKonseling::create([
            'nama' => 'Siswa Lain', 'kategori_masalah' => 'akademik', 'keluhan' => 'test',
            'kontak_wa' => '0812', 'status' => 'diproses', 'sesi_konseling_id' => $sesiKonselorB->id,
        ]);

        // Pengajuan 'baru' yang belum diklaim siapa pun — tetap harus terlihat
        // oleh semua Guru BK sebagai antrean bersama.
        $pengajuanBaru = PengajuanKonseling::create([
            'nama' => 'Siswa Baru', 'kategori_masalah' => 'akademik', 'keluhan' => 'test',
            'kontak_wa' => '0812', 'status' => 'baru',
        ]);

        $guruBkA = User::factory()->create(['konselor_id' => $this->konselorA->id]);
        $guruBkA->assignRole('Guru BK');

        Livewire::actingAs($guruBkA)
            ->test(PengajuanPerluTindakLanjutWidget::class)
            ->assertCanSeeTableRecords([$pengajuanBaru])
            ->assertCanNotSeeTableRecords([$pengajuanKonselorB]);
    }

    /**
     * @return array<string, mixed>
     */
    private function getWidgetStatValues(): array
    {
        Livewire::test(RingkasanStatsWidget::class);

        $widget = new RingkasanStatsWidget();
        $method = new \ReflectionMethod($widget, 'getStats');
        $method->setAccessible(true);

        $values = [];
        foreach ($method->invoke($widget) as $stat) {
            $values[$stat->getLabel()] = $stat->getValue();
        }

        return $values;
    }
}
