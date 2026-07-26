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
        $jenisKelamin = fake()->randomElement(['L', 'P']);

        $nama = $jenisKelamin === 'L'
            ? fake('id_ID')->firstNameMale().' '.fake('id_ID')->lastNameMale()
            : fake('id_ID')->firstNameFemale().' '.fake('id_ID')->lastNameFemale();

        $namaOrtu = fake()->randomElement(['L', 'P']) === 'L'
            ? fake('id_ID')->firstNameMale().' '.fake('id_ID')->lastNameMale()
            : fake('id_ID')->firstNameFemale().' '.fake('id_ID')->lastNameFemale();

        return [
            'nama' => $nama,
            'nisn' => fake()->unique()->numerify('00########'),
            'jenis_kelamin' => $jenisKelamin,
            'kelas_id' => Kelas::factory(),
            'nama_ortu' => $namaOrtu,
            'no_hp_ortu' => fake()->numerify('08##########'),
        ];
    }
}
