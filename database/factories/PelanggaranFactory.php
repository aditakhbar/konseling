<?php

namespace Database\Factories;

use App\Models\Konselor;
use App\Models\Pelanggaran;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pelanggaran>
 */
class PelanggaranFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'siswa_id' => Siswa::factory(),
            'konselor_id' => Konselor::factory(),
            'tanggal_kejadian' => fake()->dateTimeBetween('-3 months', 'now'),
            'kategori' => fake()->randomElement(['ringan', 'sedang', 'berat']),
            'deskripsi' => fake()->sentence(10),
            'poin_pelanggaran' => fake()->numberBetween(5, 50),
            'tindak_lanjut' => fake()->optional()->sentence(10),
            'status' => fake()->randomElement(['baru', 'diproses', 'selesai']),
        ];
    }
}
