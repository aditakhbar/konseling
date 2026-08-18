<?php

namespace Tests\Feature;

use App\Filament\Resources\LoginHistories\Pages\ListLoginHistories;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Filament\Auth\Pages\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class LoginHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_siswa_berhasil_tercatat_sebagai_riwayat_sukses(): void
    {
        $kelas = Kelas::create(['nama_kelas' => 'X-A', 'tingkat' => 'X', 'wali_kelas' => 'Pak Amir']);
        $siswa = Siswa::create(['nama' => 'Budi Tester', 'nisn' => '1234567890', 'jenis_kelamin' => 'L', 'kelas_id' => $kelas->id]);

        $this->post(route('login.submit'), [
            'nisn' => $siswa->nisn,
            'password' => $siswa->nisn,
        ])->assertRedirect(route('layanan'));

        $this->assertDatabaseHas('login_histories', [
            'guard' => 'siswa',
            'loginable_type' => Siswa::class,
            'loginable_id' => $siswa->id,
            'identifier' => $siswa->nisn,
            'status' => 'success',
        ]);
    }

    public function test_login_siswa_gagal_tercatat_sebagai_riwayat_gagal(): void
    {
        $kelas = Kelas::create(['nama_kelas' => 'X-A', 'tingkat' => 'X', 'wali_kelas' => 'Pak Amir']);
        $siswa = Siswa::create(['nama' => 'Budi Tester', 'nisn' => '1234567890', 'jenis_kelamin' => 'L', 'kelas_id' => $kelas->id]);

        $this->post(route('login.submit'), [
            'nisn' => $siswa->nisn,
            'password' => 'password-salah',
        ]);

        $this->assertDatabaseHas('login_histories', [
            'guard' => 'siswa',
            'identifier' => $siswa->nisn,
            'status' => 'failed',
        ]);
    }

    public function test_login_staf_berhasil_tercatat_sebagai_riwayat_sukses(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $user = User::factory()->create(['email' => 'staf@konseling.test', 'password' => 'password-staf']);
        $user->assignRole('Admin');

        Livewire::test(Login::class)
            ->fillForm([
                'email' => 'staf@konseling.test',
                'password' => 'password-staf',
            ])
            ->call('authenticate');

        $this->assertDatabaseHas('login_histories', [
            'guard' => 'web',
            'loginable_type' => User::class,
            'loginable_id' => $user->id,
            'identifier' => 'staf@konseling.test',
            'status' => 'success',
        ]);
    }

    public function test_login_staf_gagal_tercatat_sebagai_riwayat_gagal(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $user = User::factory()->create(['email' => 'staf@konseling.test', 'password' => 'password-staf']);
        $user->assignRole('Admin');

        Livewire::test(Login::class)
            ->fillForm([
                'email' => 'staf@konseling.test',
                'password' => 'password-salah',
            ])
            ->call('authenticate');

        $this->assertDatabaseHas('login_histories', [
            'guard' => 'web',
            'loginable_type' => User::class,
            'loginable_id' => $user->id,
            'identifier' => 'staf@konseling.test',
            'status' => 'failed',
        ]);
    }

    public function test_admin_bisa_melihat_daftar_riwayat_login(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        Livewire::actingAs($admin)
            ->test(ListLoginHistories::class)
            ->assertOk();
    }

    public function test_guru_bk_tidak_bisa_melihat_daftar_riwayat_login(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);
        $guruBk = User::factory()->create();
        $guruBk->assignRole('Guru BK');

        Livewire::actingAs($guruBk)
            ->test(ListLoginHistories::class)
            ->assertForbidden();
    }
}
