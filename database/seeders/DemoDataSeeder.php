<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Konselor;
use App\Models\Pelanggaran;
use App\Models\PengajuanKonseling;
use App\Models\SesiKonseling;
use App\Models\Siswa;
use App\Models\SuratPanggilan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    /**
     * Seed realistic demo data for manual testing across the current admin panel scope:
     * Siswa, Konselor, Kelas, Kategori Masalah, Pengajuan Konseling, Sesi Konseling,
     * Pelanggaran, and Surat Panggilan.
     */
    public function run(): void
    {
        $kelasList = Kelas::factory()->count(6)->create();

        $konselorList = Konselor::factory()->count(2)->create();

        $konselorList->each(function (Konselor $konselor, int $index): void {
            $user = User::factory()->create([
                'name' => $konselor->nama,
                'email' => 'guru' . ($index + 1) . '@konseling.com',
                'konselor_id' => $konselor->id,
            ]);
            $user->assignRole('Guru BK');
        });

        $siswaList = Siswa::factory()
            ->count(30)
            ->recycle($kelasList)
            ->create();

        SesiKonseling::factory()
            ->count(40)
            ->recycle($siswaList)
            ->recycle($konselorList)
            ->create();

        $pelanggaranList = Pelanggaran::factory()
            ->count(15)
            ->recycle($siswaList)
            ->recycle($konselorList)
            ->create();

        SuratPanggilan::factory()
            ->count(5)
            ->recycle($siswaList)
            ->recycle($konselorList)
            ->create();

        $pelanggaranList->take(3)->each(function (Pelanggaran $pelanggaran, int $index): void {
            SuratPanggilan::factory()->create([
                'nomor_surat' => 'SP-PL-' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT) . '/BK/' . now()->format('Y'),
                'siswa_id' => $pelanggaran->siswa_id,
                'konselor_id' => $pelanggaran->konselor_id,
                'pelanggaran_id' => $pelanggaran->id,
                'perihal' => 'Pemanggilan Orang Tua/Wali Terkait Pelanggaran Tata Tertib',
                'keterangan' => $pelanggaran->deskripsi,
            ]);
        });

        PengajuanKonseling::factory()
            ->count(8)
            ->sequence(
                ['status' => 'baru'],
                ['status' => 'baru'],
                ['status' => 'diproses'],
                ['status' => 'diproses'],
                ['status' => 'ditindaklanjuti'],
                ['status' => 'ditindaklanjuti'],
                ['status' => 'ditolak'],
                ['status' => 'baru'],
            )
            ->create();
    }
}
