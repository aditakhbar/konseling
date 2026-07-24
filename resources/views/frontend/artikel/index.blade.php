@extends('layouts.frontend')

@section('title', 'Artikel &amp; Cerita')

@section('content')

    <section class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center gap-4 px-6 py-8">
            <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-6 w-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z" />
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-bold text-gray-900">Artikel &amp; Cerita</h1>
                <p class="text-sm text-gray-500">Tips, wawasan, dan kisah seputar bimbingan &amp; konseling dari tim Guru BK.</p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-6 py-14">

        @if ($artikels->isEmpty())
            <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-8 text-center text-gray-500">
                Belum ada artikel yang diterbitkan.
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($artikels as $artikel)
                    <a href="{{ route('artikel.show', $artikel) }}"
                       class="group flex flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition hover:shadow-md">
                        <div class="aspect-[16/9] w-full flex-shrink-0 overflow-hidden bg-emerald-50">
                            @if ($artikel->gambar_sampul_url)
                                <img src="{{ $artikel->gambar_sampul_url }}" alt="{{ $artikel->judul }}"
                                     class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                            @else
                                <div class="flex h-full w-full items-center justify-center text-emerald-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-10 w-10">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3 8.25V18a2.25 2.25 0 002.25 2.25h13.5A2.25 2.25 0 0021 18V8.25M3 8.25V6a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 6v2.25M3 8.25h18M9.75 6h.008v.008H9.75V6z" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <h2 class="font-semibold text-gray-900 group-hover:text-emerald-700">{{ $artikel->judul }}</h2>
                            <p class="mt-2 flex-1 text-sm text-gray-500">
                                {{ $artikel->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($artikel->konten), 110) }}
                            </p>
                            <div class="mt-4 flex items-center justify-between text-xs text-gray-400">
                                <span>{{ $artikel->penulis ?: 'Tim BK' }}</span>
                                <span>{{ optional($artikel->published_at)->translatedFormat('d M Y') }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $artikels->links() }}
            </div>
        @endif
    </section>

@endsection
