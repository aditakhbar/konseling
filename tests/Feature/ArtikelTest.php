<?php

namespace Tests\Feature;

use App\Filament\Resources\Artikels\Pages\CreateArtikel;
use App\Filament\Resources\Artikels\Pages\ListArtikels;
use App\Models\Artikel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ArtikelTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_artikel_hanya_menampilkan_yang_terbit(): void
    {
        Artikel::create([
            'judul' => 'Tips Mengelola Stres Ujian',
            'konten' => 'Isi artikel yang sudah terbit.',
            'status' => 'published',
            'published_at' => now(),
        ]);

        Artikel::create([
            'judul' => 'Draft Belum Siap',
            'konten' => 'Isi artikel yang masih draft.',
            'status' => 'draft',
        ]);

        $response = $this->get(route('artikel.index'));

        $response->assertOk()
            ->assertSee('Tips Mengelola Stres Ujian')
            ->assertDontSee('Draft Belum Siap');
    }

    public function test_artikel_terjadwal_di_masa_depan_belum_tayang(): void
    {
        $artikel = Artikel::create([
            'judul' => 'Artikel Terjadwal',
            'konten' => 'Isi artikel yang baru tayang besok.',
            'status' => 'published',
            'published_at' => now()->addDay(),
        ]);

        $this->get(route('artikel.index'))
            ->assertOk()
            ->assertDontSee('Artikel Terjadwal');

        $this->get(route('artikel.show', $artikel))->assertNotFound();
    }

    public function test_daftar_admin_menandai_artikel_terjadwal_beda_dari_yang_sudah_terbit(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $sudahTerbit = Artikel::create([
            'judul' => 'Sudah Terbit', 'konten' => 'Isi.', 'status' => 'published', 'published_at' => now()->subDay(),
        ]);
        $terjadwal = Artikel::create([
            'judul' => 'Masih Terjadwal', 'konten' => 'Isi.', 'status' => 'published', 'published_at' => now()->addDay(),
        ]);

        Livewire::actingAs($admin)
            ->test(ListArtikels::class)
            ->assertTableColumnFormattedStateSet('status', 'Terbit', record: $sudahTerbit)
            ->assertTableColumnFormattedStateSet('status', 'Terjadwal', record: $terjadwal);
    }

    public function test_artikel_draft_tidak_bisa_diakses_publik(): void
    {
        $artikel = Artikel::create([
            'judul' => 'Draft Belum Siap',
            'konten' => 'Isi artikel yang masih draft.',
            'status' => 'draft',
        ]);

        $this->get(route('artikel.show', $artikel))->assertNotFound();
    }

    public function test_artikel_terbit_bisa_diakses_publik_lewat_slug(): void
    {
        $artikel = Artikel::create([
            'judul' => 'Cara Membangun Kepercayaan Diri',
            'konten' => '<p>Isi lengkap artikel.</p>',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->assertSame('cara-membangun-kepercayaan-diri', $artikel->slug);

        $response = $this->get('/artikel/cara-membangun-kepercayaan-diri');

        $response->assertOk()->assertSee('Cara Membangun Kepercayaan Diri');
    }

    public function test_slug_otomatis_unik_jika_judul_sama(): void
    {
        $pertama = Artikel::create([
            'judul' => 'Manajemen Waktu',
            'konten' => 'Isi pertama.',
            'status' => 'draft',
        ]);

        $kedua = Artikel::create([
            'judul' => 'Manajemen Waktu',
            'konten' => 'Isi kedua.',
            'status' => 'draft',
        ]);

        $this->assertSame('manajemen-waktu', $pertama->slug);
        $this->assertSame('manajemen-waktu-1', $kedua->slug);
    }

    public function test_admin_bisa_membuat_artikel_baru(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        Livewire::actingAs($admin)
            ->test(CreateArtikel::class)
            ->fillForm([
                'judul' => 'Mengenal Layanan BK',
                'konten' => 'Isi artikel tentang layanan BK.',
                'penulis' => 'Tim BK',
                'status' => 'published',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('artikels', [
            'judul' => 'Mengenal Layanan BK',
            'slug' => 'mengenal-layanan-bk',
            'status' => 'published',
        ]);
    }

    public function test_slug_manual_yang_bentrok_ditolak_dengan_error_validasi_bukan_crash(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        Artikel::create([
            'judul' => 'Artikel Pertama',
            'slug' => 'artikel-unik',
            'konten' => 'Isi.',
            'status' => 'draft',
        ]);

        Livewire::actingAs($admin)
            ->test(CreateArtikel::class)
            ->fillForm([
                'judul' => 'Artikel Kedua',
                'slug' => 'artikel-unik',
                'konten' => 'Isi lain.',
                'penulis' => 'Tim BK',
                'status' => 'draft',
            ])
            ->call('create')
            ->assertHasFormErrors(['slug' => 'unique']);

        $this->assertSame(1, Artikel::where('slug', 'artikel-unik')->count());
    }

    public function test_admin_bisa_menjadwalkan_artikel_tayang_di_masa_depan_lewat_form(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $jadwalTayang = now()->addDays(3)->startOfMinute();

        Livewire::actingAs($admin)
            ->test(CreateArtikel::class)
            ->fillForm([
                'judul' => 'Artikel Terjadwal Lewat Form',
                'konten' => 'Isi artikel yang dijadwalkan lewat form admin.',
                'penulis' => 'Tim BK',
                'status' => 'published',
                'published_at' => $jadwalTayang->format('Y-m-d H:i:s'),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $artikel = Artikel::where('judul', 'Artikel Terjadwal Lewat Form')->first();

        $this->assertNotNull($artikel);
        $this->assertTrue($jadwalTayang->equalTo($artikel->published_at));
        $this->assertFalse($artikel->isPublished());

        $this->get(route('artikel.show', $artikel))->assertNotFound();
    }
}
