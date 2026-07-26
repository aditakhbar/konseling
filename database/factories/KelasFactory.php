<?php

namespace Database\Factories;

use App\Models\Kelas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kelas>
 */
class KelasFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tingkat = fake()->randomElement(['X', 'XI', 'XII']);

        return [
            'nama_kelas' => $tingkat.'-'.fake()->unique()->randomLetter(),
            'tingkat' => $tingkat,
            'wali_kelas' => fake('id_ID')->firstName().' '.fake('id_ID')->lastName().', S.Pd',
        ];
    }
}
