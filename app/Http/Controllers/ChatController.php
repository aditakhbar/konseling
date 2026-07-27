<?php

namespace App\Http\Controllers;

use App\Models\ChatThread;
use App\Models\Konselor;
use App\Models\Siswa;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index(): View
    {
        /** @var Siswa $siswa */
        $siswa = Auth::guard('siswa')->user();

        $thread = $this->findThread($siswa);

        if (! $thread) {
            return view('frontend.chat-pilih-konselor', [
                'konselors' => Konselor::orderBy('nama')->get(),
            ]);
        }

        $this->markRepliesAsRead($thread);

        return view('frontend.chat', [
            'thread' => $thread->load(['messages.sender', 'konselor']),
            'canSendMessage' => $thread->canSiswaSendMessage(),
        ]);
    }

    public function messages(): View
    {
        /** @var Siswa $siswa */
        $siswa = Auth::guard('siswa')->user();

        $thread = $this->findThread($siswa);

        if (! $thread) {
            abort(404);
        }

        $this->markRepliesAsRead($thread);

        return view('frontend.partials.chat-messages', [
            'thread' => $thread->load(['messages.sender']),
        ]);
    }

    /**
     * Cari thread siswa yang masih aktif. Thread yang sudah lebih dari
     * ChatThread::EXPIRY_HOURS tanpa aktivitas dianggap kedaluwarsa, siswa
     * perlu memilih konselor lagi untuk memulai percakapan baru.
     */
    private function findThread(Siswa $siswa): ?ChatThread
    {
        $thread = ChatThread::where('siswa_id', $siswa->id)->latest('id')->first();

        return ($thread && ! $thread->isExpired()) ? $thread : null;
    }

    private function markRepliesAsRead(ChatThread $thread): void
    {
        $thread->messages()
            ->where('sender_type', '!=', Siswa::class)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        /** @var Siswa $siswa */
        $siswa = Auth::guard('siswa')->user();

        $thread = $this->findThread($siswa);

        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'konselor_id' => [$thread ? 'nullable' : 'required', 'exists:konselors,id'],
        ]);

        if (! $thread) {
            ChatThread::where('siswa_id', $siswa->id)
                ->where('status', '!=', 'selesai')
                ->update(['status' => 'selesai']);

            $thread = ChatThread::create([
                'siswa_id' => $siswa->id,
                'konselor_id' => $data['konselor_id'],
                'status' => 'baru',
            ]);
        }

        if (! $thread->canSiswaSendMessage()) {
            $message = 'Anda sudah mengirim '.ChatThread::MAX_PENDING_MESSAGES.' pesan berturut-turut. Mohon tunggu balasan Guru BK terlebih dahulu sebelum mengirim pesan lagi.';

            if ($request->wantsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->withErrors(['message' => $message]);
        }

        $thread->messages()->create([
            'sender_type' => Siswa::class,
            'sender_id' => $siswa->id,
            'message' => $data['message'],
        ]);

        $thread->update([
            'status' => $thread->status === 'selesai' ? 'baru' : $thread->status,
            'last_message_at' => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json(['status' => 'ok']);
        }

        return redirect()->route('chat');
    }
}
