<?php

namespace Tests\Feature;

use App\Filament\Resources\Artikels\Pages\CreateArtikel;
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
}
