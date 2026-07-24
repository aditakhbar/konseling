<?php

namespace Tests\Feature;

use App\Models\ChatThread;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CloseInactiveChatThreadsTest extends TestCase
{
    use RefreshDatabase;

    private Siswa $siswa;

    protected function setUp(): void
    {
        parent::setUp();

        $kelas = Kelas::create(['nama_kelas' => 'X-A', 'tingkat' => 'X', 'wali_kelas' => 'Pak Amir']);
        $this->siswa = Siswa::create(['nama' => 'Budi Tester', 'nisn' => '1234567890', 'jenis_kelamin' => 'L', 'kelas_id' => $kelas->id]);
    }

    public function test_thread_ditangani_yang_lama_tidak_aktif_otomatis_ditutup(): void
    {
        $thread = ChatThread::create([
            'siswa_id' => $this->siswa->id,
            'status' => 'ditangani',
            'last_message_at' => now()->subDays(10),
        ]);

        $this->artisan('chat:close-inactive')->assertExitCode(0);

        $this->assertSame('selesai', $thread->fresh()->status);
    }

    public function test_thread_ditangani_yang_masih_aktif_tidak_ditutup(): void
    {
        $thread = ChatThread::create([
            'siswa_id' => $this->siswa->id,
            'status' => 'ditangani',
            'last_message_at' => now()->subDays(2),
        ]);

        $this->artisan('chat:close-inactive')->assertExitCode(0);

        $this->assertSame('ditangani', $thread->fresh()->status);
    }

    public function test_thread_baru_yang_belum_direspons_tidak_ikut_ditutup(): void
    {
        $thread = ChatThread::create([
            'siswa_id' => $this->siswa->id,
            'status' => 'baru',
            'last_message_at' => now()->subDays(30),
        ]);

        $this->artisan('chat:close-inactive')->assertExitCode(0);

        $this->assertSame('baru', $thread->fresh()->status);
    }

    public function test_bisa_atur_jumlah_hari_lewat_opsi(): void
    {
        $thread = ChatThread::create([
            'siswa_id' => $this->siswa->id,
            'status' => 'ditangani',
            'last_message_at' => now()->subDays(3),
        ]);

        $this->artisan('chat:close-inactive', ['--days' => 2])->assertExitCode(0);

        $this->assertSame('selesai', $thread->fresh()->status);
    }
}
