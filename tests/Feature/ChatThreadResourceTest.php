<?php

namespace Tests\Feature;

use App\Filament\Resources\ChatThreads\ChatThreadResource;
use App\Filament\Resources\ChatThreads\Pages\EditChatThread;
use App\Filament\Resources\ChatThreads\Pages\ListChatThreads;
use App\Filament\Resources\ChatThreads\RelationManagers\MessagesRelationManager;
use App\Models\ChatThread;
use App\Models\Kelas;
use App\Models\Konselor;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ChatThreadResourceTest extends TestCase
{
    use RefreshDatabase;

    private Siswa $siswa;

    protected function setUp(): void
    {
        parent::setUp();

        $kelas = Kelas::create(['nama_kelas' => 'X-A', 'tingkat' => 'X', 'wali_kelas' => 'Pak Amir']);
        $this->siswa = Siswa::create(['nama' => 'Budi Tester', 'nisn' => '1234567890', 'jenis_kelamin' => 'L', 'kelas_id' => $kelas->id]);
    }

    public function test_admin_dapat_melihat_daftar_chat_thread(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $thread = ChatThread::create(['siswa_id' => $this->siswa->id, 'status' => 'baru']);
        $thread->messages()->create(['sender_type' => Siswa::class, 'sender_id' => $this->siswa->id, 'message' => 'Halo bu']);

        Livewire::actingAs($admin)
            ->test(ListChatThreads::class)
            ->assertCanSeeTableRecords([$thread]);
    }

    public function test_form_edit_menampilkan_nama_siswa(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $thread = ChatThread::create(['siswa_id' => $this->siswa->id, 'status' => 'baru']);

        Livewire::actingAs($admin)
            ->test(EditChatThread::class, ['record' => $thread->id])
            ->assertFormSet(['siswa' => ['nama' => 'Budi Tester']]);
    }

    public function test_halaman_edit_chat_thread_bisa_dirender_lewat_http(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $thread = ChatThread::create(['siswa_id' => $this->siswa->id, 'status' => 'baru']);
        $thread->messages()->create(['sender_type' => Siswa::class, 'sender_id' => $this->siswa->id, 'message' => 'Halo bu']);

        $this->actingAs($admin)
            ->get(ChatThreadResource::getUrl('edit', ['record' => $thread]))
            ->assertOk()
            ->assertSee('Percakapan dengan Budi Tester')
            ->assertSee('chat-bubble', escape: false)
            ->assertSee('Halo bu');
    }

    public function test_tampilan_chat_menampilkan_bubble_pesan(): void
    {
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $thread = ChatThread::create(['siswa_id' => $this->siswa->id, 'status' => 'baru']);
        $thread->messages()->create(['sender_type' => Siswa::class, 'sender_id' => $this->siswa->id, 'message' => 'Halo bu, saya mau curhat.']);

        Livewire::actingAs($admin)
            ->test(MessagesRelationManager::class, [
                'ownerRecord' => $thread,
                'pageClass' => EditChatThread::class,
            ])
            ->assertSee('chat-bubble', escape: false)
            ->assertSee('Halo bu, saya mau curhat.');
    }

    public function test_konselor_dapat_membalas_chat_dan_status_berubah_jadi_ditangani(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);
        $konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1']);
        $guruBk = User::factory()->create(['konselor_id' => $konselor->id]);
        $guruBk->assignRole('Guru BK');

        $thread = ChatThread::create(['siswa_id' => $this->siswa->id, 'status' => 'baru', 'konselor_id' => $konselor->id]);
        $thread->messages()->create(['sender_type' => Siswa::class, 'sender_id' => $this->siswa->id, 'message' => 'Halo bu']);

        Livewire::actingAs($guruBk)
            ->test(MessagesRelationManager::class, [
                'ownerRecord' => $thread,
                'pageClass' => EditChatThread::class,
            ])
            ->set('newMessage', 'Halo, ada yang bisa dibantu?')
            ->call('sendReply')
            ->assertHasNoErrors()
            ->assertSee('Halo, ada yang bisa dibantu?');

        $thread->refresh();

        $this->assertSame('ditangani', $thread->status);
        $this->assertSame($konselor->id, $thread->konselor_id);
        $this->assertDatabaseHas('chat_messages', [
            'chat_thread_id' => $thread->id,
            'sender_type' => User::class,
            'sender_id' => $guruBk->id,
            'message' => 'Halo, ada yang bisa dibantu?',
        ]);
    }

    public function test_konselor_lain_tidak_melihat_thread_yang_sudah_diklaim_konselor_lain(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);
        $konselorA = Konselor::create(['nama' => 'Konselor A', 'nip' => '1', 'no_hp' => '1']);
        $konselorB = Konselor::create(['nama' => 'Konselor B', 'nip' => '2', 'no_hp' => '2']);
        $guruB = User::factory()->create(['konselor_id' => $konselorB->id]);
        $guruB->assignRole('Guru BK');

        $thread = ChatThread::create(['siswa_id' => $this->siswa->id, 'status' => 'ditangani', 'konselor_id' => $konselorA->id]);

        $this->actingAs($guruB);

        $this->assertSame(0, ChatThreadResource::getEloquentQuery()->where('id', $thread->id)->count());

        $this->get(ChatThreadResource::getUrl('edit', ['record' => $thread]))
            ->assertNotFound();
    }

    public function test_guru_bk_yang_belum_ditautkan_konselor_tidak_melihat_thread_siapapun(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);
        $konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1']);
        $guruBkBelumDitautkan = User::factory()->create(['konselor_id' => null]);
        $guruBkBelumDitautkan->assignRole('Guru BK');

        $thread = ChatThread::create(['siswa_id' => $this->siswa->id, 'status' => 'baru', 'konselor_id' => $konselor->id]);

        $this->actingAs($guruBkBelumDitautkan);

        $this->assertSame(0, ChatThreadResource::getEloquentQuery()->where('id', $thread->id)->count());

        $this->get(ChatThreadResource::getUrl('edit', ['record' => $thread]))
            ->assertNotFound();
    }

    public function test_badge_navigasi_ikut_menghitung_thread_ditangani_yang_dapat_balasan_susulan(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);
        $konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1']);
        $guruBk = User::factory()->create(['konselor_id' => $konselor->id]);
        $guruBk->assignRole('Guru BK');

        $thread = ChatThread::create(['siswa_id' => $this->siswa->id, 'status' => 'ditangani', 'konselor_id' => $konselor->id]);
        // Sudah pernah dibalas (read_at terisi) — bukan pesan baru.
        $thread->messages()->create(['sender_type' => Siswa::class, 'sender_id' => $this->siswa->id, 'message' => 'Pesan lama', 'read_at' => now()]);
        $thread->messages()->create(['sender_type' => User::class, 'sender_id' => $guruBk->id, 'message' => 'Balasan lama']);

        $this->actingAs($guruBk);
        $this->assertNull(ChatThreadResource::getNavigationBadge());

        // Siswa kirim pesan susulan — status tetap "ditangani", tapi ini
        // harus tetap ke-badge karena belum dibaca staf.
        $thread->messages()->create(['sender_type' => Siswa::class, 'sender_id' => $this->siswa->id, 'message' => 'Pesan susulan']);

        $this->assertSame('1', ChatThreadResource::getNavigationBadge());
    }

    public function test_membuka_percakapan_menandai_pesan_siswa_sudah_dibaca_dan_menghilangkan_badge(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);
        $konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1']);
        $guruBk = User::factory()->create(['konselor_id' => $konselor->id]);
        $guruBk->assignRole('Guru BK');

        $thread = ChatThread::create(['siswa_id' => $this->siswa->id, 'status' => 'ditangani', 'konselor_id' => $konselor->id]);
        $thread->messages()->create(['sender_type' => Siswa::class, 'sender_id' => $this->siswa->id, 'message' => 'Pesan susulan']);

        $this->actingAs($guruBk);
        $this->assertSame('1', ChatThreadResource::getNavigationBadge());

        Livewire::actingAs($guruBk)
            ->test(MessagesRelationManager::class, [
                'ownerRecord' => $thread,
                'pageClass' => EditChatThread::class,
            ]);

        $this->assertNull(ChatThreadResource::getNavigationBadge());
    }

    public function test_form_edit_menampilkan_nama_konselor_penanggung_jawab(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);
        $konselor = Konselor::create(['nama' => 'Bu Siti', 'nip' => '1', 'no_hp' => '1']);
        $guruBk = User::factory()->create(['konselor_id' => $konselor->id]);
        $guruBk->assignRole('Guru BK');

        $thread = ChatThread::create(['siswa_id' => $this->siswa->id, 'status' => 'baru', 'konselor_id' => $konselor->id]);

        Livewire::actingAs($guruBk)
            ->test(EditChatThread::class, ['record' => $thread->id])
            ->assertFormSet(['konselor' => ['nama' => 'Bu Siti']]);
    }

}
