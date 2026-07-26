<?php

namespace Database\Factories;

use App\Models\Konselor;
use App\Models\Siswa;
use App\Models\SuratPanggilan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SuratPanggilan>
 */
class SuratPanggilanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nomor_surat' => fake()->unique()->numerify('SP-####/BK/' . now()->format('Y')),
            'siswa_id' => Siswa::factory(),
            'konselor_id' => Konselor::factory(),
            'pelanggaran_id' => null,
            'perihal' => fake()->randomElement([
                'Pemanggilan Orang Tua/Wali Terkait Pelanggaran Tata Tertib',
                'Pemanggilan Orang Tua/Wali Terkait Perkembangan Belajar Siswa',
            ]),
            'keterangan' => fake()->optional()->randomElement([
                'Mohon kehadiran orang tua/wali untuk membahas perkembangan siswa.',
                'Pertemuan membahas tindak lanjut atas pelanggaran yang dilakukan siswa.',
                'Diharapkan orang tua/wali dapat hadir tepat waktu sesuai jadwal.',
                'Pertemuan bersifat penting untuk kelancaran proses pembinaan siswa.',
            ]),
            'tanggal_surat' => fake()->dateTimeBetween('-1 month', 'now'),
            'tanggal_pertemuan' => fake()->dateTimeBetween('now', '+2 weeks'),
            'status' => fake()->randomElement(['belum_dikirim', 'terkirim', 'hadir', 'tidak_hadir']),
        ];
    }
}
