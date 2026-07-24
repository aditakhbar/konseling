@extends('layouts.frontend')

@section('title', 'Chat dengan Guru BK')

@section('content')

    <section class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-2xl items-center gap-4 px-6 py-8">
            <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-6 w-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-bold text-gray-900">Chat dengan Guru BK</h1>
                <p class="text-sm text-gray-500">Ruang aman untuk bercerita &mdash; Guru BK siap mendengarkan.</p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-2xl px-6 py-10">

        @if (session('status'))
            <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @php
            $statusLabel = match ($thread->status) {
                'baru' => 'Baru',
                'ditangani' => 'Ditangani',
                'selesai' => 'Selesai',
                default => ucfirst($thread->status),
            };
            $statusBadge = match ($thread->status) {
                'baru' => 'bg-red-100 text-red-700',
                'ditangani' => 'bg-amber-100 text-amber-700',
                'selesai' => 'bg-emerald-100 text-emerald-700',
                default => 'bg-gray-100 text-gray-700',
            };
        @endphp

        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-gray-100 bg-gray-50 px-4 py-3">
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-gray-900">{{ $thread->konselor->nama ?? 'Guru BK' }}</p>
                    <p class="text-xs text-gray-500">{{ $thread->konselor ? 'Guru BK' : 'Belum ditangani' }}</p>
                </div>
                <span class="flex-shrink-0 rounded-lg px-2.5 py-1 text-xs font-semibold {{ $statusBadge }}">
                    {{ $statusLabel }}
                </span>
            </div>

            <div id="chat-scroll" class="flex h-[22rem] flex-col gap-3 overflow-y-auto bg-white p-4">
                @include('frontend.partials.chat-messages')
            </div>

            @if ($thread->status === 'selesai')
                <p class="border-t border-amber-200 bg-amber-50 px-4 py-2 text-center text-xs text-amber-800">
                    Percakapan ini sudah ditandai selesai oleh Guru BK. Kirim pesan untuk membuka kembali.
                </p>
            @endif

            <p id="chat-inline-error" class="hidden border-t border-red-200 bg-red-50 px-4 py-2 text-center text-xs text-red-700"></p>

            @if ($canSendMessage)
                <form id="chat-form" method="POST" action="{{ route('chat.store') }}" class="flex items-center gap-2 border-t border-gray-200 bg-white p-3">
                    @csrf
                    <input id="chat-input" type="text" name="message" placeholder="Tulis pesan..." required maxlength="2000" autocomplete="off"
                           class="flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-emerald-500 disabled:bg-gray-100">
                    <button id="chat-send-btn" type="submit"
                            class="flex-shrink-0 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-500 disabled:bg-emerald-300">
                        Kirim
                    </button>
                </form>
            @else
                <div class="border-t border-gray-200 bg-gray-50 px-4 py-3 text-center text-xs text-gray-500">
                    Anda sudah mengirim {{ \App\Models\ChatThread::MAX_PENDING_MESSAGES }} pesan berturut-turut.
                    Mohon tunggu balasan Guru BK sebelum mengirim pesan lagi.
                </div>
            @endif
        </div>
    </section>

    <script>
        (function () {
            var scrollBox = document.getElementById('chat-scroll');
            var form = document.getElementById('chat-form');
            var input = document.getElementById('chat-input');
            var sendBtn = document.getElementById('chat-send-btn');
            var inlineError = document.getElementById('chat-inline-error');

            function isNearBottom() {
                if (!scrollBox) {
                    return true;
                }

                return scrollBox.scrollHeight - scrollBox.scrollTop - scrollBox.clientHeight < 80;
            }

            function scrollToBottom() {
                if (scrollBox) {
                    scrollBox.scrollTop = scrollBox.scrollHeight;
                }
            }

            function showError(message) {
                if (!inlineError) {
                    return;
                }

                inlineError.textContent = message;
                inlineError.classList.remove('hidden');
            }

            function hideError() {
                if (inlineError) {
                    inlineError.classList.add('hidden');
                }
            }

            function refreshMessages(forceScroll) {
                if (!scrollBox || document.hidden) {
                    return;
                }

                var stickToBottom = forceScroll || isNearBottom();

                fetch('{{ route('chat.messages') }}', {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                })
                    .then(function (response) {
                        return response.ok ? response.text() : null;
                    })
                    .then(function (html) {
                        if (html === null) {
                            return;
                        }

                        scrollBox.innerHTML = html;

                        if (stickToBottom) {
                            scrollToBottom();
                        }
                    })
                    .catch(function () {
                        // Diamkan saja kalau gagal, coba lagi di interval berikutnya.
                    });
            }

            scrollToBottom();
            setInterval(refreshMessages, 6000);

            if (form && input && sendBtn) {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    hideError();

                    var messageText = input.value.trim();
                    if (messageText === '') {
                        return;
                    }

                    var formData = new FormData(form);

                    input.disabled = true;
                    sendBtn.disabled = true;

                    fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: formData,
                    })
                        .then(function (response) {
                            return response.json().then(function (data) {
                                return { ok: response.ok, data: data };
                            });
                        })
                        .then(function (result) {
                            if (result.ok) {
                                input.value = '';
                                refreshMessages(true);
                            } else {
                                showError(result.data.message || 'Gagal mengirim pesan. Coba lagi.');
                            }
                        })
                        .catch(function () {
                            showError('Gagal mengirim pesan. Periksa koneksi internet Anda.');
                        })
                        .finally(function () {
                            input.disabled = false;
                            sendBtn.disabled = false;
                            input.focus();
                        });
                });
            }
        })();
    </script>

@endsection
