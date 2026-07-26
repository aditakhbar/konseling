<?php

namespace Database\Seeders;

use App\Models\Artikel;
use App\Models\ChatMessage;
use App\Models\ChatThread;
use App\Models\KategoriMasalah;
use App\Models\Kelas;
use App\Models\Konselor;
use App\Models\Pelanggaran;
use App\Models\PengajuanKonseling;
use App\Models\SesiKonseling;
use App\Models\Siswa;
use App\Models\SuratPanggilan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with realistic dummy data for
     * local development. Does not touch the existing Admin user.
     */
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);

        collect([
            'akademik' => 'Kesulitan mengikuti pelajaran atau menurunnya prestasi belajar.',
            'pribadi' => 'Masalah kepercayaan diri, emosi, atau pengembangan diri siswa.',
            'sosial' => 'Konflik pertemanan, perundungan, atau kesulitan bersosialisasi.',
            'karir' => 'Kebingungan memilih jurusan kuliah atau rencana karier.',
            'lainnya' => 'Isu di luar kategori lain yang memerlukan bimbingan konselor.',
        ])->each(fn (string $keterangan, string $nama) => KategoriMasalah::firstOrCreate(
            ['nama' => $nama],
            ['keterangan' => $keterangan]
        ));

        $kelas = Kelas::factory(6)->create();

        $siswa = $kelas->flatMap(
            fn (Kelas $k) => Siswa::factory(10)->create(['kelas_id' => $k->id])
        );

        $konselor = Konselor::factory(4)->create();

        $konselor->each(function (Konselor $k) {
            $user = User::factory()->create([
                'name' => $k->nama,
                'email' => Str::slug($k->nama, '.').'@konseling.sch.id',
                'password' => Hash::make('password'),
                'konselor_id' => $k->id,
            ]);
            $user->assignRole('Guru BK');
        });

        PengajuanKonseling::factory(20)->create()->each(function (PengajuanKonseling $p) use ($siswa) {
            $s = $siswa->random();
            $p->update([
                'siswa_id' => $s->id,
                'nama' => $s->nama,
                'nisn' => $s->nisn,
                'kelas' => $s->kelas->nama_kelas,
            ]);
        });

        PengajuanKonseling::factory(10)->create();

        SesiKonseling::factory(40)->create([
            'siswa_id' => fn () => $siswa->random()->id,
            'konselor_id' => fn () => $konselor->random()->id,
        ]);

        $pelanggaran = Pelanggaran::factory(25)->create([
            'siswa_id' => fn () => $siswa->random()->id,
            'konselor_id' => fn () => $konselor->random()->id,
        ]);

        collect(range(1, 12))->each(function () use ($siswa, $konselor, $pelanggaran) {
            $s = $siswa->random();
            $terkait = $pelanggaran->where('siswa_id', $s->id)->first();

            SuratPanggilan::factory()->create([
                'siswa_id' => $s->id,
                'konselor_id' => $konselor->random()->id,
                'pelanggaran_id' => $terkait?->id,
            ]);
        });

        $this->seedArtikel();
        $this->seedChat($siswa->random(15), $konselor);
    }

    private function seedArtikel(): void
    {
        $artikel = [
            ['judul' => 'Mengelola Stres Menjelang Ujian', 'status' => 'published'],
            ['judul' => 'Cara Membangun Kepercayaan Diri di Sekolah', 'status' => 'published'],
            ['judul' => 'Tips Memilih Jurusan Kuliah yang Tepat', 'status' => 'published'],
            ['judul' => 'Mengenali dan Mencegah Perundungan di Sekolah', 'status' => 'published'],
            ['judul' => 'Pentingnya Manajemen Waktu bagi Pelajar', 'status' => 'published'],
            ['judul' => 'Membangun Komunikasi Sehat dengan Orang Tua', 'status' => 'draft'],
            ['judul' => 'Mengatasi Rasa Cemas Berlebihan', 'status' => 'draft'],
            ['judul' => 'Kiat Bergaul Sehat di Lingkungan Sekolah', 'status' => 'published'],
        ];

        foreach ($artikel as $item) {
            Artikel::firstOrCreate(
                ['judul' => $item['judul']],
                [
                    'ringkasan' => fake()->sentence(15),
                    'konten' => collect(fake()->paragraphs(5))->map(fn (string $p) => "<p>{$p}</p>")->implode(''),
                    'penulis' => 'Tim Bimbingan Konseling',
                    'status' => $item['status'],
                    'published_at' => $item['status'] === 'published' ? fake()->dateTimeBetween('-2 months', 'now') : null,
                ]
            );
        }
    }

    private function seedChat($siswaSubset, $konselor): void
    {
        $siswaSubset->each(function (Siswa $s) use ($konselor) {
            $k = $konselor->random();

            $thread = ChatThread::create([
                'siswa_id' => $s->id,
                'konselor_id' => $k->id,
                'status' => fake()->randomElement(['baru', 'dibalas', 'ditutup']),
            ]);

            $user = User::where('konselor_id', $k->id)->first();

            $keluhan = fake()->randomElement([
                'Akhir-akhir ini saya susah fokus belajar karena banyak pikiran, Bu/Pak.',
                'Saya lagi ada masalah sama teman sekelas dan bingung harus gimana.',
                'Saya merasa cemas terus menjelang ujian semester ini.',
                'Saya masih bingung mau lanjut kuliah ambil jurusan apa.',
                'Belakangan ini saya sering merasa kurang percaya diri di kelas.',
            ]);

            $balasanKedua = fake()->randomElement([
                'Baik, terima kasih sudah mau cerita. Boleh dijelaskan lebih detail sejak kapan ini terjadi?',
                'Saya mengerti perasaanmu. Coba ceritakan lebih lanjut supaya Bapak/Ibu bisa bantu carikan solusinya.',
                'Terima kasih sudah terbuka. Kalau berkenan, kita bisa jadwalkan sesi konseling langsung ya.',
            ]);

            $messages = [
                ['sender_type' => Siswa::class, 'sender_id' => $s->id, 'message' => 'Selamat pagi Bu/Pak, saya ingin berkonsultasi.'],
                ['sender_type' => User::class, 'sender_id' => $user?->id ?? 0, 'message' => 'Selamat pagi, silakan ceritakan apa yang sedang kamu alami.'],
                ['sender_type' => Siswa::class, 'sender_id' => $s->id, 'message' => $keluhan],
                ['sender_type' => User::class, 'sender_id' => $user?->id ?? 0, 'message' => $balasanKedua],
            ];

            $lastAt = now()->subMinutes(fake()->numberBetween(5, 500));

            foreach ($messages as $m) {
                ChatMessage::create($m + [
                    'chat_thread_id' => $thread->id,
                    'read_at' => fake()->boolean(70) ? $lastAt : null,
                    'created_at' => $lastAt,
                    'updated_at' => $lastAt,
                ]);
                $lastAt = $lastAt->clone()->addMinutes(fake()->numberBetween(1, 30));
            }

            $thread->update(['last_message_at' => $lastAt]);
        });
    }
}
