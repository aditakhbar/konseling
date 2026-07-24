@forelse ($thread->messages as $message)
    @php $dariSiswa = $message->sender_type === \App\Models\Siswa::class; @endphp
    <div class="flex {{ $dariSiswa ? 'justify-end' : 'justify-start' }}">
        <div class="max-w-[75%]">
            @unless ($dariSiswa)
                <span class="mb-1 ml-0.5 block text-xs font-semibold text-gray-500">{{ $message->sender_name }}</span>
            @endunless
            <div class="rounded-lg px-3 py-2 text-sm leading-relaxed {{ $dariSiswa ? 'bg-emerald-600 text-white' : 'border border-gray-200 bg-white text-gray-800' }}">
                {{ $message->message }}
            </div>
            <span class="mt-1 block text-[11px] text-gray-400 {{ $dariSiswa ? 'text-right' : '' }}">
                {{ $message->created_at->translatedFormat('d M, H:i') }}
            </span>
        </div>
    </div>
@empty
    <p class="m-auto text-center text-sm text-gray-400">Belum ada percakapan. Kirim pesan pertama di bawah ini.</p>
@endforelse
