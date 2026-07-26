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
        $deskripsi = [
            'Siswa terlambat masuk sekolah tanpa keterangan yang jelas.',
            'Siswa tidak mengerjakan tugas sekolah selama beberapa kali berturut-turut.',
            'Siswa kedapatan membawa gawai ke sekolah saat jam pelajaran berlangsung.',
            'Siswa terlibat cekcok dengan teman sekelas di lingkungan sekolah.',
            'Siswa tidak mengikuti upacara bendera tanpa alasan yang jelas.',
            'Siswa melanggar aturan seragam sekolah yang berlaku.',
            'Siswa kedapatan merokok di area lingkungan sekolah.',
            'Siswa membolos pada jam pelajaran tertentu.',
        ];

        $tindakLanjut = [
            'Siswa diberikan pembinaan dan surat peringatan pertama.',
            'Orang tua siswa telah dihubungi untuk membahas permasalahan ini.',
            'Siswa mengikuti sesi konseling lanjutan bersama Guru BK.',
            'Siswa membuat surat pernyataan untuk tidak mengulangi perbuatannya.',
            'Wali kelas turut memantau perkembangan sikap siswa selanjutnya.',
        ];

        return [
            'siswa_id' => Siswa::factory(),
            'konselor_id' => Konselor::factory(),
            'tanggal_kejadian' => fake()->dateTimeBetween('-3 months', 'now'),
            'kategori' => fake()->randomElement(['ringan', 'sedang', 'berat']),
            'deskripsi' => fake()->randomElement($deskripsi),
            'poin_pelanggaran' => fake()->numberBetween(5, 50),
            'tindak_lanjut' => fake()->optional()->randomElement($tindakLanjut),
            'status' => fake()->randomElement(['baru', 'diproses', 'selesai']),
        ];
    }
}
