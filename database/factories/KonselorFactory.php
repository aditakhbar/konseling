<?php

namespace Database\Factories;

use App\Models\Konselor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Konselor>
 */
class KonselorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => fake('id_ID')->firstName().' '.fake('id_ID')->lastName().', S.Pd',
            'nip' => fake()->unique()->numerify('19########0#001'),
            'no_hp' => fake()->numerify('08##########'),
            'bidang_keahlian' => fake()->randomElement(['Bimbingan Pribadi-Sosial', 'Bimbingan Akademik', 'Bimbingan Karier']),
        ];
    }
}
