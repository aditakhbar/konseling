<?php

namespace App\Http\Controllers;

use App\Models\ChatThread;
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
        $thread = $this->resolveThread();

        $this->markRepliesAsRead($thread);

        return view('frontend.chat', [
            'thread' => $thread->load(['messages.sender', 'konselor']),
            'canSendMessage' => $thread->canSiswaSendMessage(),
        ]);
    }

    public function messages(): View
    {
        $thread = $this->resolveThread();

        $this->markRepliesAsRead($thread);

        return view('frontend.partials.chat-messages', [
            'thread' => $thread->load(['messages.sender']),
        ]);
    }

    private function resolveThread(): ChatThread
    {
        /** @var Siswa $siswa */
        $siswa = Auth::guard('siswa')->user();

        return ChatThread::firstOrCreate(
            ['siswa_id' => $siswa->id],
            ['status' => 'baru']
        );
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

        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $thread = $this->resolveThread();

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
