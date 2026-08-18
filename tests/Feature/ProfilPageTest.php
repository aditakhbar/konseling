<?php

namespace Tests\Feature;

use App\Models\Konselor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfilPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_konselor_tanpa_foto_menampilkan_avatar_inisial(): void
    {
        Konselor::factory()->create(['nama' => 'Budi Santoso']);

        $response = $this->get(route('profil'));

        // Halaman ini juga punya <img> lain (foto gedung sekolah), jadi cek
        // spesifik alt text foto konselor yang seharusnya TIDAK ada — bukan
        // cek '<img' secara umum.
        $response->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('alt="Foto Budi Santoso"', false);
    }

    public function test_konselor_dengan_foto_menampilkan_foto_asli(): void
    {
        Konselor::factory()->create([
            'nama' => 'Siti Aminah',
            'foto' => 'konselor/siti.jpg',
        ]);

        $response = $this->get(route('profil'));

        $response->assertOk()
            ->assertSee('Siti Aminah')
            ->assertSee('storage/konselor/siti.jpg', false);
    }
}
