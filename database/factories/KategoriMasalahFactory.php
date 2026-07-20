<?php

namespace Database\Factories;

use App\Models\KategoriMasalah;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KategoriMasalah>
 */
class KategoriMasalahFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->unique()->word(),
            'keterangan' => fake()->optional()->sentence(8),
        ];
    }
}
