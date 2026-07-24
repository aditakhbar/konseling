@extends('layouts.frontend')

@section('title', 'Riwayat Pengajuan Saya')

@section('content')

    <section class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-3xl flex-wrap items-center justify-between gap-4 px-6 py-8">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Riwayat Pengajuan Saya</h1>
                <p class="mt-1 text-sm text-gray-500">Pantau status pengajuan konseling yang pernah Anda kirimkan.</p>
            </div>
            <span class="flex-shrink-0 rounded-full bg-emerald-100 px-4 py-1.5 text-sm font-semibold text-emerald-700">
                {{ $pengajuans->count() }} pengajuan
            </span>
        </div>
    </section>

    <section class="mx-auto max-w-3xl px-6 py-10">

        @if ($pengajuans->isEmpty())
            <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-8 text-center text-gray-500">
                Anda belum pernah mengajukan konseling.
                <a href="{{ route('layanan') }}" class="font-semibold text-emerald-700 hover:underline">Ajukan sekarang</a>.
            </div>
        @else
            <div class="space-y-5">
                @foreach ($pengajuans as $pengajuan)
                    @php
                        $statusLabel = match ($pengajuan->status) {
                            'baru' => 'Baru',
                            'diproses' => 'Diproses',
                            'ditindaklanjuti' => 'Ditindaklanjuti',
                            'ditolak' => 'Ditolak',
                            default => ucfirst($pengajuan->status),
                        };
                        $statusClass = match ($pengajuan->status) {
                            'baru' => 'bg-red-100 text-red-700',
                            'diproses' => 'bg-amber-100 text-amber-800',
                            'ditindaklanjuti' => 'bg-emerald-100 text-emerald-700',
                            'ditolak' => 'bg-gray-200 text-gray-600',
                            default => 'bg-gray-200 text-gray-600',
                        };
                        $accentClass = match ($pengajuan->status) {
                            'baru' => 'border-l-red-400',
                            'diproses' => 'border-l-amber-400',
                            'ditindaklanjuti' => 'border-l-emerald-400',
                            'ditolak' => 'border-l-gray-300',
                            default => 'border-l-gray-300',
                        };
                        $categoryIcon = match ($pengajuan->kategori_masalah) {
                            'akademik' => 'M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25',
                            'pribadi' => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z',
                            'sosial' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
                            'karir' => 'M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0',
                            default => 'M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z',
                        };
                    @endphp

                    <div class="flex items-start gap-4 rounded-2xl border border-gray-200 {{ $accentClass }} border-l-4 bg-white p-6 shadow-sm">
                        <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $categoryIcon }}" />
                            </svg>
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">
                                        {{ ucfirst($pengajuan->kategori_masalah) }}
                                    </span>
                                    <p class="mt-2 text-xs text-gray-400">
                                        Diajukan {{ $pengajuan->created_at->translatedFormat('d M Y, H:i') }}
                                    </p>
                                </div>
                                <span class="flex-shrink-0 rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </div>

                            <div class="mt-4 border-l-2 border-gray-200 pl-3">
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Keluhan Anda</p>
                                <p class="mt-1 text-sm text-gray-600">{{ $pengajuan->keluhan }}</p>
                            </div>

                            @if ($pengajuan->status === 'ditindaklanjuti' && $pengajuan->sesiKonseling)
                                <div class="mt-4 rounded-lg bg-emerald-50 p-4 text-sm text-emerald-800">
                                    <p class="font-semibold">Sesi konseling dijadwalkan</p>
                                    <p class="mt-1">
                                        Konselor: {{ $pengajuan->sesiKonseling->konselor->nama ?? '-' }}
                                    </p>
                                    <p>
                                        Jadwal: {{ optional($pengajuan->sesiKonseling->jadwal)->translatedFormat('d M Y, H:i') ?? '-' }} WIB
                                    </p>
                                    @if ($pengajuan->sesiKonseling->catatan)
                                        <p class="mt-2 border-t border-emerald-200 pt-2">
                                            Catatan Guru BK: {{ $pengajuan->sesiKonseling->catatan }}
                                        </p>
                                    @endif
                                </div>
                            @endif

                            @if ($pengajuan->status === 'ditolak' && $pengajuan->catatan_admin)
                                <div class="mt-4 rounded-lg bg-gray-100 p-4 text-sm text-gray-600">
                                    <p class="font-semibold text-gray-700">Alasan penolakan</p>
                                    <p class="mt-1">{{ $pengajuan->catatan_admin }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

@endsection
