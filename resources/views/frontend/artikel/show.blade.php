@extends('layouts.frontend')

@section('title', $artikel->judul)

@section('content')

    <section class="border-b border-gray-200 bg-white">
        <div class="mx-auto max-w-3xl px-6 py-8">
            <a href="{{ route('artikel.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-700 hover:underline">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Kembali ke Artikel &amp; Cerita
            </a>
            <h1 class="mt-4 text-2xl font-bold text-gray-900 sm:text-3xl">{{ $artikel->judul }}</h1>
            <div class="mt-3 flex items-center gap-3 text-sm text-gray-500">
                <span class="font-medium text-gray-700">{{ $artikel->penulis ?: 'Tim BK' }}</span>
                <span>&middot;</span>
                <span>{{ optional($artikel->published_at)->translatedFormat('d M Y') }}</span>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-3xl px-6 py-10">
        @if ($artikel->gambar_sampul_url)
            <img src="{{ $artikel->gambar_sampul_url }}" alt="{{ $artikel->judul }}"
                 class="mb-8 aspect-[16/9] w-full rounded-2xl object-cover shadow-sm">
        @endif

        <div class="artikel-konten text-gray-700">
            {!! $artikel->konten !!}
        </div>
    </section>

    @if ($artikelLain->isNotEmpty())
        <section class="bg-gray-100">
            <div class="mx-auto max-w-3xl px-6 py-12">
                <h2 class="text-lg font-bold text-gray-900">Artikel Lainnya</h2>
                <div class="mt-5 space-y-4">
                    @foreach ($artikelLain as $lain)
                        <a href="{{ route('artikel.show', $lain) }}"
                           class="block rounded-xl border border-gray-200 bg-white p-4 shadow-sm transition hover:shadow-md">
                            <p class="font-semibold text-gray-900">{{ $lain->judul }}</p>
                            <p class="mt-1 text-xs text-gray-400">{{ optional($lain->published_at)->translatedFormat('d M Y') }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection
