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
        $keluhan = [
            'Saya merasa kesulitan mengikuti pelajaran belakangan ini dan nilai saya menurun.',
            'Saya sering merasa cemas dan sulit berkonsentrasi saat belajar di kelas.',
            'Saya mengalami masalah dengan teman sekelas dan merasa tidak nyaman di sekolah.',
            'Saya masih bingung menentukan pilihan jurusan untuk melanjutkan pendidikan nanti.',
            'Saya merasa kurang percaya diri saat harus tampil atau berbicara di depan kelas.',
            'Belakangan ini saya sulit mengatur waktu antara belajar dan kegiatan lainnya.',
            'Saya ingin berkonsultasi terkait tekanan yang saya rasakan dari lingkungan keluarga.',
            'Saya merasa sulit beradaptasi dengan lingkungan pertemanan yang baru di sekolah.',
        ];

        return [
            'nama' => fake('id_ID')->firstName().' '.fake('id_ID')->lastName(),
            'nisn' => fake()->optional()->numerify('00########'),
            'kelas' => fake()->randomElement(['X-A', 'X-B', 'XI-A', 'XI-B', 'XII-A', 'XII-B']),
            'kategori_masalah' => fake()->randomElement(['akademik', 'pribadi', 'sosial', 'karir', 'lainnya']),
            'keluhan' => fake()->randomElement($keluhan),
            'kontak_wa' => fake()->numerify('08##########'),
            'jadwal_diinginkan' => fake()->optional()->dateTimeBetween('now', '+2 weeks'),
            'status' => 'baru',
        ];
    }
}
