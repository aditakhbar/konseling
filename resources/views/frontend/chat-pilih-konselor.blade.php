@extends('layouts.frontend')

@section('title', 'Pilih Guru BK')

@section('content')

    <section class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-2xl items-center gap-4 px-6 py-8">
            <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-6 w-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-bold text-gray-900">Pilih Guru BK</h1>
                <p class="text-sm text-gray-500">Pilih Guru BK yang ingin kamu ajak bicara untuk memulai percakapan.</p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-2xl px-6 py-10">

        <div class="mb-6 rounded-lg border border-gray-200 bg-gray-50 p-3 text-xs text-gray-500">
            Sesi chat berlaku selama 24 jam sejak pesan terakhir. Setelah itu, percakapan otomatis diarsipkan dan kamu perlu memilih Guru BK lagi untuk melanjutkan.
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if ($konselors->isEmpty())
            <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-8 text-center text-gray-500">
                Data Guru BK belum tersedia. Silakan hubungi pihak sekolah.
            </div>
        @else
            <form method="POST" action="{{ route('chat.store') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @foreach ($konselors as $konselor)
                        <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm has-[:checked]:border-emerald-500 has-[:checked]:ring-1 has-[:checked]:ring-emerald-500">
                            <input type="radio" name="konselor_id" value="{{ $konselor->id }}"
                                   class="mt-1 h-4 w-4 border-gray-300 text-emerald-600 focus:ring-emerald-500"
                                   {{ old('konselor_id') == $konselor->id ? 'checked' : '' }} required>
                            <span>
                                <span class="block font-semibold text-gray-900">{{ $konselor->nama }}</span>
                                @if ($konselor->jadwal)
                                    <span class="mt-1 inline-block rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                                        {{ $konselor->jadwal }}
                                    </span>
                                @endif
                            </span>
                        </label>
                    @endforeach
                </div>

                <div>
                    <label for="message" class="mb-1 block text-sm font-medium text-gray-700">Pesan pertama</label>
                    <textarea id="message" name="message" rows="3" required maxlength="2000"
                              placeholder="Ceritakan apa yang ingin kamu sampaikan..."
                              class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-emerald-500">{{ old('message') }}</textarea>
                </div>

                <button type="submit"
                        class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-500">
                    Mulai Chat
                </button>
            </form>
        @endif
    </section>

@endsection
