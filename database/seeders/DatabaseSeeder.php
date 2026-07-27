<?php

namespace Database\Seeders;

use App\Models\KategoriMasalah;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed data penting yang dibutuhkan aplikasi agar bisa berjalan:
     * role, akun Admin, dan kategori masalah untuk form pengajuan publik.
     * Tidak membuat data dummy (siswa/konselor/chat/artikel/dll).
     */
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@konseling.com'],
            ['name' => 'Administrator', 'password' => Hash::make('123')]
        );
        $admin->syncRoles(['Admin']);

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
    }
}
