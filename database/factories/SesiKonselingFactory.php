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
        $catatan = [
            'Siswa menunjukkan perkembangan yang baik setelah sesi konseling berlangsung.',
            'Konselor memberikan beberapa saran praktis untuk membantu siswa mengelola masalahnya.',
            'Siswa tampak lebih tenang dan mulai terbuka membicarakan permasalahannya.',
            'Diperlukan sesi lanjutan untuk memantau perkembangan siswa lebih jauh.',
            'Siswa berkomitmen untuk menerapkan saran yang diberikan konselor.',
            'Orang tua turut dilibatkan dalam proses pendampingan siswa.',
            'Siswa mulai menunjukkan perubahan sikap yang positif di kelas.',
            'Konselor merekomendasikan siswa untuk mengikuti kegiatan ekstrakurikuler.',
        ];

        return [
            'siswa_id' => Siswa::factory(),
            'konselor_id' => Konselor::factory(),
            'jadwal' => fake()->dateTimeBetween('-3 months', '+1 month'),
            'kategori_masalah' => fake()->randomElement(['akademik', 'pribadi', 'sosial', 'karir', 'lainnya']),
            'status' => fake()->randomElement(['terjadwal', 'selesai', 'dibatalkan', 'tidak_hadir']),
            'catatan' => fake()->randomElement($catatan),
        ];
    }
}
