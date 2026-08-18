@php
    $statusLabel = match ($thread->status) {
        'baru' => 'Baru',
        'ditangani' => 'Ditangani',
        'selesai' => 'Selesai',
        default => ucfirst($thread->status),
    };
    $statusColor = match ($thread->status) {
        'baru' => '#dc2626',
        'ditangani' => '#d97706',
        'selesai' => '#059669',
        default => '#6b7280',
    };
    $initials = collect(explode(' ', $thread->siswa?->nama ?? '?'))
        ->map(fn ($word) => mb_substr($word, 0, 1))
        ->take(2)
        ->implode('');
@endphp

<div
    {{-- .visible menjeda polling begitu tab ini tidak sedang dilihat (Page
    Visibility API) — tanpa ini, staf yang membiarkan panel chat terbuka di
    tab background sepanjang shift tetap memicu content()/markSiswaMessagesAsRead()
    tiap 6 detik terus-menerus walau tidak ada yang benar-benar melihatnya. --}}
    wire:poll.6s.visible
    x-data="{
        scrollToBottom() {
            // wire:poll.6s bisa morph/re-init komponen Alpine ini di antara
            // setTimeout() dijadwalkan dan dijalankan (lihat x-init & handler
            // chat-message-sent di bawah) — kalau itu terjadi, this.$refs
            // dari instance Alpine yang lama sudah undefined saat closure-nya
            // baru jalan. Guard ini supaya tidak throw TypeError ke console;
            // instance Alpine yang baru (hasil morph) toh akan menjadwalkan
            // scroll-nya sendiri lewat x-init miliknya.
            const el = this.$refs?.chatScroll;
            if (el) { el.scrollTop = el.scrollHeight; }
        },
    }"
    x-init="$nextTick(() => setTimeout(scrollToBottom, 50))"
    x-on:chat-message-sent.window="$nextTick(() => setTimeout(scrollToBottom, 50))"
    class="chat-widget"
>
    <style>
        .chat-widget { color-scheme: light; border-radius: .875rem; overflow: hidden; background: #fff; box-shadow: 0 1px 2px rgba(0,0,0,.05), 0 1px 8px rgba(0,0,0,.06); border: 1px solid rgba(0,0,0,.06); }
        .chat-header { display: flex; align-items: center; gap: .75rem; padding: .875rem 1.125rem; background: linear-gradient(135deg, #065f46, #059669); color: #fff; }
        .chat-avatar { flex-shrink: 0; width: 2.5rem; height: 2.5rem; border-radius: 9999px; background: rgba(255,255,255,.18); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: .8rem; letter-spacing: .02em; }
        .chat-header-info { flex: 1; min-width: 0; }
        .chat-header-name { font-weight: 600; font-size: .9rem; line-height: 1.2; }
        .chat-header-sub { font-size: .72rem; color: rgba(255,255,255,.75); margin-top: .125rem; }
        .chat-status-pill { flex-shrink: 0; font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .03em; padding: .2rem .6rem; border-radius: 9999px; background: #fff; }

        .chat-scroll { height: 22rem; overflow-y: auto; padding: 1rem; display: flex; flex-direction: column; gap: .375rem; background: #f3f4f6; }
        .chat-row { display: flex; align-items: flex-end; gap: .5rem; }
        .chat-row.is-mine { justify-content: flex-end; }
        .chat-row.is-theirs { justify-content: flex-start; }
        .chat-row-avatar { flex-shrink: 0; width: 1.75rem; height: 1.75rem; border-radius: 9999px; background: #d1d5db; color: #4b5563; display: flex; align-items: center; justify-content: center; font-size: .65rem; font-weight: 700; }
        .chat-bubble-group { display: flex; flex-direction: column; max-width: 72%; }
        .chat-sender { font-size: .68rem; font-weight: 600; color: #6b7280; margin: 0 0 .2rem .25rem; }
        .chat-bubble { padding: .5rem .8rem; border-radius: 1.1rem; font-size: .875rem; line-height: 1.45; word-break: break-word; }
        .chat-bubble.is-mine { background: #059669; color: #fff; border-bottom-right-radius: .3rem; }
        .chat-bubble.is-theirs { background: #fff; color: #111827; border: 1px solid #e5e7eb; border-bottom-left-radius: .3rem; box-shadow: 0 1px 1px rgba(0,0,0,.03); }
        .chat-time { display: block; font-size: .63rem; margin-top: .3rem; opacity: .65; }
        .chat-bubble.is-mine .chat-time { text-align: right; }
        .chat-empty { margin: auto; text-align: center; color: #9ca3af; font-size: .8rem; }

        .chat-composer { display: flex; align-items: center; gap: .5rem; padding: .75rem; background: #fff; border-top: 1px solid #e5e7eb; color-scheme: light; }
        .chat-composer input { flex: 1; border: 1px solid #d1d5db; border-radius: 9999px; padding: .55rem 1rem; font-size: .875rem; background: #fff; color: #111827; caret-color: #111827; }
        .chat-composer input::placeholder { color: #9ca3af; }
        .chat-composer input:focus { outline: none; border-color: #059669; box-shadow: 0 0 0 3px rgba(5,150,105,.15); }
        .chat-composer input:disabled { background: #f3f4f6; }
        .chat-send-btn { flex-shrink: 0; width: 2.5rem; height: 2.5rem; border-radius: 9999px; background: #059669; color: #fff; border: none; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: background-color .15s; }
        .chat-send-btn:hover { background: #047857; }
        .chat-send-btn:disabled { background: #a7f3d0; cursor: default; }
    </style>

    <div class="chat-header">
        <div class="chat-avatar">{{ $initials }}</div>
        <div class="chat-header-info">
            <div class="chat-header-name">{{ $thread->siswa?->nama ?? 'Siswa tidak ditemukan' }}</div>
            <div class="chat-header-sub">
                NISN {{ $thread->siswa?->nisn ?? '-' }}
                @if ($thread->konselor)
                    &middot; ditangani {{ $thread->konselor->nama }}
                @endif
            </div>
        </div>
        <span class="chat-status-pill" style="color: {{ $statusColor }};">{{ $statusLabel }}</span>
    </div>

    <div class="chat-scroll" x-ref="chatScroll">
        @forelse ($messages as $message)
            @php $isMine = $message->sender_type === \App\Models\User::class; @endphp
            <div class="chat-row {{ $isMine ? 'is-mine' : 'is-theirs' }}">
                @unless ($isMine)
                    <div class="chat-row-avatar">{{ mb_substr($message->sender_name, 0, 1) }}</div>
                @endunless
                <div class="chat-bubble-group">
                    @unless ($isMine)
                        <span class="chat-sender">{{ $message->sender_name }}</span>
                    @endunless
                    <div class="chat-bubble {{ $isMine ? 'is-mine' : 'is-theirs' }}">
                        {{ $message->message }}
                        <span class="chat-time">{{ $message->created_at->translatedFormat('d M, H:i') }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="chat-empty">Belum ada percakapan. Kirim pesan pertama di bawah ini.</div>
        @endforelse
    </div>

    <div class="chat-composer">
        <input
            type="text"
            wire:model="newMessage"
            wire:keydown.enter="sendReply"
            placeholder="Tulis balasan..."
            autocomplete="off"
        >
        <button type="button" class="chat-send-btn" wire:click="sendReply" wire:loading.attr="disabled" wire:target="sendReply" aria-label="Kirim">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" style="width: 1.1rem; height: 1.1rem;">
                <path d="M3.105 2.289a.75.75 0 00-.826.95l1.414 4.925A1.5 1.5 0 005.135 9.25h6.115a.75.75 0 010 1.5H5.135a1.5 1.5 0 00-1.442 1.086l-1.414 4.926a.75.75 0 00.826.95 28.896 28.896 0 0015.293-7.154.75.75 0 000-1.115A28.897 28.897 0 003.105 2.289z" />
            </svg>
        </button>
    </div>
</div>
