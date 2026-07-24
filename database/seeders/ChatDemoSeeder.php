<?php

namespace Database\Seeders;

use App\Models\ChatThread;
use App\Models\Kelas;
use App\Models\Konselor;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class ChatDemoSeeder extends Seeder
{
    /**
     * Seed sample students, a counselor, and chat threads in different
     * states so the chat + unread-badge feature can be tested manually.
     */
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);

        $kelas = Kelas::firstOrCreate(
            ['nama_kelas' => 'X-A'],
            ['tingkat' => 'X', 'wali_kelas' => 'Pak Amir']
        );

        $konselor = Konselor::firstOrCreate(
            ['nip' => '198001012024011001'],
            ['nama' => 'Siti Aminah, S.Pd', 'no_hp' => '081234500001', 'bidang_keahlian' => 'Bimbingan Pribadi-Sosial']
        );

        $guruBk = User::firstOrCreate(
            ['email' => 'guru1@konseling.com'],
            ['name' => $konselor->nama, 'password' => bcrypt('password123'), 'konselor_id' => $konselor->id]
        );
        $guruBk->syncRoles(['Guru BK']);

        // Siswa 1: belum pernah ganti password (login pakai NISN sebagai password juga).
        $siswaBaru = Siswa::firstOrCreate(
            ['nisn' => '1001001001'],
            ['nama' => 'Ahmad Fauzi', 'jenis_kelamin' => 'L', 'kelas_id' => $kelas->id, 'nama_ortu' => 'Bpk. Fauzan', 'no_hp_ortu' => '081234500011']
        );

        $threadBaru = ChatThread::firstOrCreate(['siswa_id' => $siswaBaru->id], ['status' => 'baru']);
        if ($threadBaru->messages()->doesntExist()) {
            $threadBaru->messages()->create([
                'sender_type' => Siswa::class,
                'sender_id' => $siswaBaru->id,
                'message' => 'Assalamualaikum bu, saya mau curhat soal kesulitan belajar matematika.',
            ]);
            $threadBaru->update(['last_message_at' => now()->subHours(3)]);
        }

        // Siswa 2: password sudah diganti, percakapan sudah berjalan dan semua pesan sudah dibaca.
        $siswaAktif = Siswa::firstOrCreate(
            ['nisn' => '1001001002'],
            ['nama' => 'Bunga Citra', 'jenis_kelamin' => 'P', 'kelas_id' => $kelas->id, 'nama_ortu' => 'Ibu Wulan', 'no_hp_ortu' => '081234500012', 'password' => 'password123', 'must_change_password' => false]
        );

        $threadAktif = ChatThread::firstOrCreate(
            ['siswa_id' => $siswaAktif->id],
            ['status' => 'ditangani', 'konselor_id' => $konselor->id]
        );
        if ($threadAktif->messages()->doesntExist()) {
            $threadAktif->messages()->create([
                'sender_type' => Siswa::class,
                'sender_id' => $siswaAktif->id,
                'message' => 'Bu, saya izin konsultasi soal rencana lanjut kuliah.',
                'read_at' => now()->subDay(),
            ]);
            $threadAktif->messages()->create([
                'sender_type' => User::class,
                'sender_id' => $guruBk->id,
                'message' => 'Boleh, silakan. Kamu tertarik ke jurusan apa?',
                'read_at' => now()->subDay(),
            ]);
            $threadAktif->update(['konselor_id' => $konselor->id, 'status' => 'ditangani', 'last_message_at' => now()->subDay()]);
        }

        // Siswa 3: password sudah diganti, punya balasan konselor yang BELUM dibaca (untuk tes badge notifikasi).
        $siswaUnread = Siswa::firstOrCreate(
            ['nisn' => '1001001003'],
            ['nama' => 'Cahyo Nugroho', 'jenis_kelamin' => 'L', 'kelas_id' => $kelas->id, 'nama_ortu' => 'Bpk. Nugroho', 'no_hp_ortu' => '081234500013', 'password' => 'password123', 'must_change_password' => false]
        );

        $threadUnread = ChatThread::firstOrCreate(
            ['siswa_id' => $siswaUnread->id],
            ['status' => 'ditangani', 'konselor_id' => $konselor->id]
        );
        if ($threadUnread->messages()->doesntExist()) {
            $threadUnread->messages()->create([
                'sender_type' => Siswa::class,
                'sender_id' => $siswaUnread->id,
                'message' => 'Bu, saya sering ditegur guru karena sering terlambat. Saya bingung harus bagaimana.',
                'read_at' => now()->subHours(2),
            ]);
            $threadUnread->messages()->create([
                'sender_type' => User::class,
                'sender_id' => $guruBk->id,
                'message' => 'Terima kasih sudah cerita. Besok kita ngobrol langsung di ruang BK ya, jam istirahat.',
            ]);
            $threadUnread->update(['konselor_id' => $konselor->id, 'status' => 'ditangani', 'last_message_at' => now()->subHour()]);
        }

        $this->command?->info('Akun untuk testing:');
        $this->command?->table(
            ['Peran', 'Login', 'Password', 'Catatan'],
            [
                ['Admin', 'admin@konseling.com', '123', 'dari DatabaseSeeder'],
                ['Guru BK', 'guru1@konseling.com', 'password123', 'konselor: ' . $konselor->nama],
                ['Siswa (belum ganti password)', $siswaBaru->nisn, $siswaBaru->nisn, 'thread baru, belum ditangani'],
                ['Siswa (sudah ganti password)', $siswaAktif->nisn, 'password123', 'percakapan sudah dibaca semua'],
                ['Siswa (sudah ganti password)', $siswaUnread->nisn, 'password123', 'ada balasan BK yang belum dibaca -> badge muncul'],
            ]
        );
    }
}
