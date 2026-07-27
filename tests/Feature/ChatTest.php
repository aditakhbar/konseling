<?php

namespace Tests\Feature;

use App\Models\ChatThread;
use App\Models\Konselor;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatTest extends TestCase
{
    use RefreshDatabase;

    public function test_chat_tidak_bisa_diakses_tanpa_login(): void
    {
        $this->get(route('chat'))->assertRedirect(route('login'));
    }

    public function test_siswa_dengan_password_default_dipaksa_ganti_password_sebelum_chat(): void
    {
        $siswa = Siswa::factory()->create();

        $this->actingAs($siswa, 'siswa')
            ->get(route('chat'))
            ->assertRedirect(route('password.edit'));
    }

    public function test_halaman_chat_menampilkan_pilihan_konselor_jika_belum_ada_thread(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);
        $konselor = Konselor::factory()->create(['nama' => 'Bu Rahmi']);

        $this->actingAs($siswa, 'siswa')
            ->get(route('chat'))
            ->assertOk()
            ->assertSee('Pilih Guru BK')
            ->assertSee('Bu Rahmi');
    }

    public function test_thread_lebih_dari_24_jam_tidak_aktif_dianggap_kedaluwarsa(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);
        $konselor = Konselor::factory()->create();

        ChatThread::create([
            'siswa_id' => $siswa->id,
            'konselor_id' => $konselor->id,
            'status' => 'ditangani',
            'last_message_at' => now()->subHours(25),
        ]);

        $this->actingAs($siswa, 'siswa')
            ->get(route('chat'))
            ->assertOk()
            ->assertSee('Pilih Guru BK');
    }

    public function test_thread_kurang_dari_24_jam_tidak_aktif_masih_dianggap_aktif(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);
        $konselor = Konselor::factory()->create();

        ChatThread::create([
            'siswa_id' => $siswa->id,
            'konselor_id' => $konselor->id,
            'status' => 'ditangani',
            'last_message_at' => now()->subHours(23),
        ]);

        $this->actingAs($siswa, 'siswa')
            ->get(route('chat'))
            ->assertOk()
            ->assertDontSee('Pilih Guru BK');
    }

    public function test_kirim_pesan_setelah_thread_lama_kedaluwarsa_membuat_thread_baru_dan_menutup_yang_lama(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);
        $konselorLama = Konselor::factory()->create();
        $konselorBaru = Konselor::factory()->create();

        $threadLama = ChatThread::create([
            'siswa_id' => $siswa->id,
            'konselor_id' => $konselorLama->id,
            'status' => 'ditangani',
            'last_message_at' => now()->subHours(25),
        ]);

        $this->actingAs($siswa, 'siswa')->post(route('chat.store'), [
            'message' => 'Halo lagi bu, mau curhat lagi.',
            'konselor_id' => $konselorBaru->id,
        ])->assertRedirect(route('chat'));

        $this->assertSame('selesai', $threadLama->fresh()->status);

        $threadBaru = ChatThread::where('siswa_id', $siswa->id)->latest('id')->first();
        $this->assertNotSame($threadLama->id, $threadBaru->id);
        $this->assertSame($konselorBaru->id, $threadBaru->konselor_id);
        $this->assertSame('baru', $threadBaru->status);
    }

    public function test_konselor_id_wajib_diisi_saat_memulai_chat_pertama_kali(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);

        $this->actingAs($siswa, 'siswa')
            ->post(route('chat.store'), ['message' => 'Halo bu, saya mau curhat.'])
            ->assertSessionHasErrors('konselor_id');

        $this->assertDatabaseCount('chat_threads', 0);
    }

    public function test_siswa_dapat_mengirim_pesan_dan_thread_otomatis_dibuat(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);
        $konselor = Konselor::factory()->create();

        $this->assertDatabaseCount('chat_threads', 0);

        $response = $this->actingAs($siswa, 'siswa')->post(route('chat.store'), [
            'message' => 'Halo bu, saya mau curhat.',
            'konselor_id' => $konselor->id,
        ]);

        $response->assertRedirect(route('chat'));

        $thread = ChatThread::firstWhere('siswa_id', $siswa->id);
        $this->assertNotNull($thread);
        $this->assertSame('baru', $thread->status);
        $this->assertSame($konselor->id, $thread->konselor_id);

        $this->assertDatabaseHas('chat_messages', [
            'chat_thread_id' => $thread->id,
            'sender_type' => Siswa::class,
            'sender_id' => $siswa->id,
            'message' => 'Halo bu, saya mau curhat.',
        ]);
    }

    public function test_pesan_kedua_siswa_masuk_ke_thread_yang_sama(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);
        $konselor = Konselor::factory()->create();

        $this->actingAs($siswa, 'siswa')->post(route('chat.store'), ['message' => 'Pesan pertama', 'konselor_id' => $konselor->id]);
        $this->actingAs($siswa, 'siswa')->post(route('chat.store'), ['message' => 'Pesan kedua']);

        $this->assertDatabaseCount('chat_threads', 1);
        $this->assertSame(2, ChatThread::first()->messages()->count());
    }

    public function test_siswa_hanya_melihat_pesan_miliknya_sendiri(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);
        $siswaLain = Siswa::factory()->create(['must_change_password' => false]);
        $konselor = Konselor::factory()->create();

        $this->actingAs($siswa, 'siswa')->post(route('chat.store'), ['message' => 'Pesan milik siswa ini', 'konselor_id' => $konselor->id]);
        $this->actingAs($siswaLain, 'siswa')->post(route('chat.store'), ['message' => 'Pesan milik siswa lain', 'konselor_id' => $konselor->id]);

        $this->actingAs($siswa, 'siswa')
            ->get(route('chat'))
            ->assertOk()
            ->assertSee('Pesan milik siswa ini')
            ->assertDontSee('Pesan milik siswa lain');
    }

    public function test_thread_selesai_otomatis_dibuka_kembali_saat_siswa_kirim_pesan_baru(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);

        $thread = ChatThread::create(['siswa_id' => $siswa->id, 'status' => 'selesai']);

        $this->actingAs($siswa, 'siswa')
            ->post(route('chat.store'), ['message' => 'Bu, saya mau tanya lagi.'])
            ->assertRedirect(route('chat'));

        $this->assertSame('baru', $thread->fresh()->status);
    }

    public function test_siswa_tidak_bisa_spam_lebih_dari_batas_pesan_tanpa_balasan(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);
        $konselor = Konselor::factory()->create();

        for ($i = 1; $i <= ChatThread::MAX_PENDING_MESSAGES; $i++) {
            $this->actingAs($siswa, 'siswa')
                ->post(route('chat.store'), ['message' => "Pesan ke-{$i}", 'konselor_id' => $konselor->id])
                ->assertRedirect(route('chat'));
        }

        $this->actingAs($siswa, 'siswa')
            ->post(route('chat.store'), ['message' => 'Pesan spam'])
            ->assertSessionHasErrors('message');

        $thread = ChatThread::firstWhere('siswa_id', $siswa->id);
        $this->assertSame(ChatThread::MAX_PENDING_MESSAGES, $thread->messages()->count());
    }

    public function test_kirim_pesan_via_ajax_mengembalikan_json_tanpa_redirect(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);
        $konselor = Konselor::factory()->create();

        $response = $this->actingAs($siswa, 'siswa')->postJson(route('chat.store'), [
            'message' => 'Halo bu, ini lewat AJAX.',
            'konselor_id' => $konselor->id,
        ]);

        $response->assertOk();
        $response->assertJson(['status' => 'ok']);

        $this->assertDatabaseHas('chat_messages', [
            'message' => 'Halo bu, ini lewat AJAX.',
        ]);
    }

    public function test_batas_spam_via_ajax_mengembalikan_422_dengan_pesan(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);

        $thread = ChatThread::create(['siswa_id' => $siswa->id, 'status' => 'baru']);
        for ($i = 1; $i <= ChatThread::MAX_PENDING_MESSAGES; $i++) {
            $thread->messages()->create(['sender_type' => Siswa::class, 'sender_id' => $siswa->id, 'message' => "Pesan ke-{$i}"]);
        }

        $response = $this->actingAs($siswa, 'siswa')->postJson(route('chat.store'), [
            'message' => 'Pesan spam',
        ]);

        $response->assertStatus(422);
        $response->assertJsonStructure(['message']);
    }

    public function test_siswa_bisa_kirim_pesan_lagi_setelah_dibalas_guru_bk(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);
        $admin = User::factory()->create();

        $thread = ChatThread::create(['siswa_id' => $siswa->id, 'status' => 'baru']);
        for ($i = 1; $i <= ChatThread::MAX_PENDING_MESSAGES; $i++) {
            $thread->messages()->create(['sender_type' => Siswa::class, 'sender_id' => $siswa->id, 'message' => "Pesan ke-{$i}"]);
        }

        $this->actingAs($siswa, 'siswa')
            ->post(route('chat.store'), ['message' => 'Pesan tambahan'])
            ->assertSessionHasErrors('message');

        $thread->messages()->create(['sender_type' => User::class, 'sender_id' => $admin->id, 'message' => 'Baik, saya bantu ya.']);

        $this->actingAs($siswa, 'siswa')
            ->post(route('chat.store'), ['message' => 'Terima kasih bu'])
            ->assertRedirect(route('chat'));
    }

    public function test_pesan_kosong_ditolak(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);

        $this->actingAs($siswa, 'siswa')
            ->post(route('chat.store'), ['message' => ''])
            ->assertSessionHasErrors('message');
    }

    public function test_badge_navbar_muncul_saat_ada_balasan_konselor_yang_belum_dibaca(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);
        $admin = User::factory()->create();

        $thread = ChatThread::create(['siswa_id' => $siswa->id, 'status' => 'baru']);
        $thread->messages()->create(['sender_type' => Siswa::class, 'sender_id' => $siswa->id, 'message' => 'Halo bu']);

        $this->assertSame(0, $siswa->unreadChatMessagesCount());

        $thread->messages()->create(['sender_type' => User::class, 'sender_id' => $admin->id, 'message' => 'Halo, ada yang bisa dibantu?']);

        $this->assertSame(1, $siswa->fresh()->unreadChatMessagesCount());

        $response = $this->actingAs($siswa, 'siswa')->get(route('beranda'));

        $response->assertOk();
        $response->assertSee('bg-red-500', escape: false);
    }

    public function test_badge_hilang_setelah_siswa_membuka_halaman_chat(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);
        $admin = User::factory()->create();

        $thread = ChatThread::create(['siswa_id' => $siswa->id, 'status' => 'baru']);
        $thread->messages()->create(['sender_type' => User::class, 'sender_id' => $admin->id, 'message' => 'Halo, ada yang bisa dibantu?']);

        $this->assertSame(1, $siswa->fresh()->unreadChatMessagesCount());

        $this->actingAs($siswa, 'siswa')
            ->get(route('chat'))
            ->assertOk();

        $this->assertSame(0, $siswa->fresh()->unreadChatMessagesCount());
    }

    public function test_endpoint_polling_mengembalikan_pesan_terbaru_milik_siswa_sendiri(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);
        $siswaLain = Siswa::factory()->create(['must_change_password' => false]);
        $konselor = Konselor::factory()->create();

        $this->actingAs($siswa, 'siswa')->post(route('chat.store'), ['message' => 'Pesan milik siswa ini', 'konselor_id' => $konselor->id]);
        $this->actingAs($siswaLain, 'siswa')->post(route('chat.store'), ['message' => 'Pesan milik siswa lain', 'konselor_id' => $konselor->id]);

        $this->actingAs($siswa, 'siswa')
            ->get(route('chat.messages'))
            ->assertOk()
            ->assertSee('Pesan milik siswa ini')
            ->assertDontSee('Pesan milik siswa lain');
    }

    public function test_endpoint_polling_menandai_balasan_sudah_dibaca(): void
    {
        $siswa = Siswa::factory()->create(['must_change_password' => false]);
        $admin = User::factory()->create();

        $thread = ChatThread::create(['siswa_id' => $siswa->id, 'status' => 'baru']);
        $thread->messages()->create(['sender_type' => User::class, 'sender_id' => $admin->id, 'message' => 'Halo, ada yang bisa dibantu?']);

        $this->assertSame(1, $siswa->fresh()->unreadChatMessagesCount());

        $this->actingAs($siswa, 'siswa')
            ->get(route('chat.messages'))
            ->assertOk();

        $this->assertSame(0, $siswa->fresh()->unreadChatMessagesCount());
    }

    public function test_endpoint_polling_tidak_bisa_diakses_tanpa_login(): void
    {
        $this->get(route('chat.messages'))->assertRedirect(route('login'));
    }
}
