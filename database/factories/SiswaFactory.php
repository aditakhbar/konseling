<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Siswa>
 */
class SiswaFactory extends Factory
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
            'nisn' => fake()->unique()->numerify('00########'),
            'jenis_kelamin' => fake()->randomElement(['L', 'P']),
            'kelas_id' => Kelas::factory(),
            'nama_ortu' => fake()->name(),
            'no_hp_ortu' => fake()->numerify('08##########'),
        ];
    }
}
