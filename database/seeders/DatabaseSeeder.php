<?php

namespace Database\Seeders;

use App\Models\KategoriMasalah;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@konseling.com'],
            ['name' => 'Admin BK', 'password' => bcrypt('123')]
        );
        $admin->syncRoles(['Admin']);

        collect(['akademik', 'pribadi', 'sosial', 'karir', 'lainnya'])
            ->each(fn (string $nama) => KategoriMasalah::firstOrCreate(['nama' => $nama]));

        if (app()->environment('local')) {
            $this->call(DemoDataSeeder::class);
        }
    }
}
