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
            ['name' => 'Administrator', 'password' => Hash::make('Payakumbuhkbg')]
        );
        $admin->syncRoles(['Admin']);

        collect(['akademik', 'pribadi', 'sosial', 'karir', 'lainnya'])
            ->each(fn (string $nama) => KategoriMasalah::firstOrCreate(['nama' => $nama]));
    }
}
