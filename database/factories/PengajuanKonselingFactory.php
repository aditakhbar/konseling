<?php

namespace Database\Factories;

use App\Models\PengajuanKonseling;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PengajuanKonseling>
 */
class PengajuanKonselingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'nisn' => fake()->optional()->numerify('00########'),
            'kelas' => fake()->randomElement(['X-A', 'X-B', 'XI-A', 'XI-B', 'XII-A', 'XII-B']),
            'kategori_masalah' => fake()->randomElement(['akademik', 'pribadi', 'sosial', 'karir', 'lainnya']),
            'keluhan' => fake()->paragraph(2),
            'kontak_wa' => fake()->numerify('08##########'),
            'jadwal_diinginkan' => fake()->optional()->dateTimeBetween('now', '+2 weeks'),
            'status' => 'baru',
        ];
    }
}
