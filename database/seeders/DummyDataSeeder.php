<?php

namespace Database\Seeders;

use App\Models\Artikel;
use App\Models\ChatThread;
use App\Models\Kelas;
use App\Models\Konselor;
use App\Models\LoginHistory;
use App\Models\Pelanggaran;
use App\Models\PengajuanKonseling;
use App\Models\SesiKonseling;
use App\Models\Siswa;
use App\Models\SuratPanggilan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Data dummy untuk eksplorasi/demo lokal — JANGAN dijalankan di server
 * produksi. DatabaseSeeder (role, akun Admin, kategori masalah) tetap
 * jadi satu-satunya seeder yang aman dipakai di produksi; seeder ini
 * menumpuk data contoh di atasnya, khusus untuk dev/demo.
 *
 * Jalankan: php artisan db:seed --class=DummyDataSeeder
 * (atau php artisan migrate:fresh --seed=DummyDataSeeder untuk mulai bersih)
 */
class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(DatabaseSeeder::class);

        $kelas = Kelas::factory()->count(6)->create();
        $konselors = Konselor::factory()->count(3)->create();

        // Akun Guru BK, satu per konselor, password sama-sama "password"
        // biar gampang dicoba login.
        $guruBkByKonselorId = $konselors->mapWithKeys(function (Konselor $konselor, int $i) {
            $user = User::firstOrCreate(
                ['email' => "gurubk{$i}@konseling.test"],
                ['name' => $konselor->nama, 'password' => Hash::make('password'), 'konselor_id' => $konselor->id]
            );
            $user->konselor_id = $konselor->id;
            $user->save();
            $user->syncRoles(['Guru BK']);

            return [$konselor->id => $user];
        });

        $siswas = $kelas->flatMap(fn (Kelas $k) => Siswa::factory()->count(5)->create([
            'kelas_id' => $k->id,
            'must_change_password' => false,
        ]));

        // Sesi konseling
        $siswas->random(15)->each(fn (Siswa $siswa) => SesiKonseling::factory()->create([
            'siswa_id' => $siswa->id,
            'konselor_id' => $konselors->random()->id,
        ]));

        // Pelanggaran, sebagian dilanjutkan jadi surat panggilan
        $pelanggarans = $siswas->random(12)->map(fn (Siswa $siswa) => Pelanggaran::factory()->create([
            'siswa_id' => $siswa->id,
            'konselor_id' => $konselors->random()->id,
        ]));

        $pelanggarans->random(5)->each(fn (Pelanggaran $pelanggaran) => SuratPanggilan::factory()->create([
            'siswa_id' => $pelanggaran->siswa_id,
            'konselor_id' => $pelanggaran->konselor_id,
            'pelanggaran_id' => $pelanggaran->id,
        ]));
        collect(range(1, 3))->each(fn () => SuratPanggilan::factory()->create([
            'siswa_id' => $siswas->random()->id,
            'konselor_id' => $konselors->random()->id,
        ]));

        // Pengajuan konseling: campur status biar daftar & dashboard variatif
        PengajuanKonseling::factory()->count(6)->create(['status' => 'baru']);
        PengajuanKonseling::factory()->count(3)->create([
            'status' => 'ditolak',
            'catatan_admin' => 'Sudah tertangani lewat jalur lain, tidak perlu ditindaklanjuti.',
        ]);
        $siswas->random(5)->each(function (Siswa $siswa) use ($konselors) {
            $sesi = SesiKonseling::factory()->create([
                'siswa_id' => $siswa->id,
                'konselor_id' => $konselors->random()->id,
                'status' => 'terjadwal',
            ]);

            PengajuanKonseling::factory()->create([
                'nama' => $siswa->nama,
                'nisn' => $siswa->nisn,
                'kelas' => $siswa->kelas->nama_kelas,
                'siswa_id' => $siswa->id,
                'sesi_konseling_id' => $sesi->id,
                'status' => 'ditindaklanjuti',
            ]);
        });

        // Chat: beberapa percakapan dengan status & pesan campuran, termasuk
        // yang belum dibaca staf supaya badge notifikasi kelihatan jalan.
        $pesanSiswa = [
            'Bu, saya mau curhat soal nilai ulangan yang turun terus.',
            'Permisi bu, saya lagi ada masalah sama teman sekelas.',
            'Bu, boleh minta saran soal pilihan jurusan kuliah?',
            'Assalamualaikum bu, saya izin cerita soal kondisi di rumah.',
            'Bu, akhir-akhir ini saya susah fokus belajar.',
            'Halo bu, ada waktu buat konsultasi sebentar?',
        ];
        $pesanKonselor = [
            'Halo, terima kasih sudah cerita ya. Boleh diceritakan lebih lengkap?',
            'Baik, ibu/bapak dengarkan dulu ya. Sejak kapan ini dirasakan?',
            'Terima kasih infonya, nanti kita bahas lebih lanjut pas sesi konseling ya.',
            'Oke, ibu/bapak coba bantu carikan solusinya ya.',
        ];

        collect(range(1, 6))->each(function (int $i) use ($siswas, $konselors, $guruBkByKonselorId, $pesanSiswa, $pesanKonselor) {
            $siswa = $siswas->random();
            $konselor = $konselors->random();
            $status = fake()->randomElement(['baru', 'ditangani', 'ditangani', 'selesai']);

            $thread = ChatThread::create([
                'siswa_id' => $siswa->id,
                'konselor_id' => $konselor->id,
                'status' => $status,
                'last_message_at' => now()->subHours(fake()->numberBetween(1, 48)),
            ]);

            $thread->messages()->create([
                'sender_type' => Siswa::class,
                'sender_id' => $siswa->id,
                'message' => fake()->randomElement($pesanSiswa),
                'read_at' => $status !== 'baru' ? now() : null,
            ]);

            if ($status !== 'baru') {
                $thread->messages()->create([
                    'sender_type' => User::class,
                    'sender_id' => $guruBkByKonselorId[$konselor->id]->id,
                    'message' => fake()->randomElement($pesanKonselor),
                    'read_at' => now(),
                ]);

                if ($status === 'ditangani' && fake()->boolean(50)) {
                    // Pesan susulan yang belum dibaca staf.
                    $thread->messages()->create([
                        'sender_type' => Siswa::class,
                        'sender_id' => $siswa->id,
                        'message' => 'Baik bu, terima kasih. Saya coba dulu ya.',
                        'read_at' => null,
                    ]);
                }
            }
        });

        // Artikel: beberapa terbit, satu draft, satu terjadwal di masa depan.
        $isiArtikel = '<p>Ini contoh isi artikel untuk keperluan demo. Silakan diedit atau dihapus lewat panel admin.</p><p>Konten ini sengaja dibuat generik supaya bisa dipakai di semua artikel dummy.</p>';

        collect([
            'Tips Mengelola Stres Menjelang Ujian',
            'Pentingnya Bimbingan Karier Sejak SMA',
            'Cara Membangun Kepercayaan Diri di Sekolah',
            'Mengenal Layanan Bimbingan Konseling',
            'Menjaga Kesehatan Mental Selama Masa Sekolah',
        ])->each(fn (string $judul) => Artikel::create([
            'judul' => $judul,
            'konten' => $isiArtikel,
            'ringkasan' => 'Ringkasan singkat untuk artikel "'.$judul.'".',
            'penulis' => 'Tim BK',
            'status' => 'published',
            'published_at' => now()->subDays(fake()->numberBetween(1, 60)),
        ]));

        Artikel::create([
            'judul' => 'Draft Artikel Belum Siap Terbit',
            'konten' => $isiArtikel,
            'ringkasan' => 'Masih draft, belum ditinjau.',
            'penulis' => 'Tim BK',
            'status' => 'draft',
        ]);

        Artikel::create([
            'judul' => 'Artikel Terjadwal Tayang Minggu Depan',
            'konten' => $isiArtikel,
            'ringkasan' => 'Contoh artikel yang dijadwalkan tayang di masa depan.',
            'penulis' => 'Tim BK',
            'status' => 'published',
            'published_at' => now()->addWeek(),
        ]);

        // Riwayat login: sekadar contoh biar halaman Riwayat Login tidak kosong.
        $admin = User::where('email', 'admin@konseling.com')->first();
        $guruBkByKonselorId->values()->push($admin)->each(function (User $user) {
            LoginHistory::create([
                'guard' => 'web',
                'loginable_type' => User::class,
                'loginable_id' => $user->id,
                'identifier' => $user->email,
                'status' => 'success',
                'ip_address' => fake()->ipv4(),
                'user_agent' => fake()->userAgent(),
            ]);
        });
        LoginHistory::create([
            'guard' => 'web',
            'identifier' => 'staf.tidak.dikenal@contoh.test',
            'status' => 'failed',
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
        ]);

        $this->command?->info('Data dummy selesai dibuat. Login staf contoh: gurubk0@konseling.test / password (dst. gurubk1, gurubk2).');
    }
}
