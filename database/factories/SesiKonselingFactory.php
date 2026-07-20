<?php

namespace Database\Factories;

use App\Models\Konselor;
use App\Models\SesiKonseling;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SesiKonseling>
 */
class SesiKonselingFactory extends Factory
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
            'jadwal' => fake()->dateTimeBetween('-3 months', '+1 month'),
            'kategori_masalah' => fake()->randomElement(['akademik', 'pribadi', 'sosial', 'karir', 'lainnya']),
            'status' => fake()->randomElement(['terjadwal', 'selesai', 'dibatalkan', 'tidak_hadir']),
            'catatan' => fake()->sentence(12),
        ];
    }
}
