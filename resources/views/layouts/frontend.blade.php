<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name')) &mdash; Bimbingan &amp; Konseling</title>
    <link rel="icon" type="image/png" href="{{ versioned_asset('images/logo-smkn2guguak.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-gradient-to-br from-emerald-50 via-white to-amber-50 text-gray-800 antialiased">

    @php
        $navLinks = [
            ['route' => 'beranda', 'label' => 'Beranda'],
            ['route' => 'profil', 'label' => 'Profil BK'],
            ['route' => 'layanan', 'label' => 'Layanan'],
            ['route' => 'artikel.index', 'label' => 'Artikel', 'match' => 'artikel.*'],
            ['route' => 'kontak', 'label' => 'Kontak'],
        ];
        $siswaAktif = Auth::guard('siswa')->user();
        $unreadChatCount = $siswaAktif?->unreadChatMessagesCount() ?? 0;
        $unreadPengajuanCount = $siswaAktif?->unreadPengajuanCount() ?? 0;
        $unreadTotalCount = $unreadChatCount + $unreadPengajuanCount;
    @endphp

    <header class="border-b-4 border-amber-400 bg-emerald-950 text-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-6 py-3">
            <a href="{{ route('beranda') }}" class="flex items-center gap-3">
                <x-school-logo class="h-14 w-14" />
                <span class="flex flex-col leading-tight">
                    <span class="text-base font-bold tracking-wide sm:text-lg">{{ config('app.name') }}</span>
                    <span class="text-xs text-amber-400">Bimbingan &amp; Konseling</span>
                </span>
            </a>

            <nav class="hidden items-center gap-1 text-sm font-semibold uppercase tracking-wide md:flex">
                @foreach ($navLinks as $link)
                    <a href="{{ route($link['route']) }}"
                       class="border-b-2 px-3 py-6 transition-colors {{ request()->routeIs($link['match'] ?? $link['route']) ? 'border-amber-400 text-amber-400' : 'border-transparent text-gray-200 hover:border-amber-400/50 hover:text-amber-400' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="hidden md:block">
                @auth('siswa')
                    <details class="relative">
                        <summary class="relative flex cursor-pointer list-none items-center gap-1.5 rounded border border-white/30 px-3 py-2 text-sm font-medium hover:border-white/60 [&::-webkit-details-marker]:hidden">
                            {{ $siswaAktif->nama }}
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd" />
                            </svg>
                            @if ($unreadTotalCount > 0)
                                <span class="absolute -right-1 -top-1 flex h-3 w-3">
                                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-400 opacity-75"></span>
                                    <span class="relative inline-flex h-3 w-3 rounded-full bg-red-500"></span>
                                </span>
                            @endif
                        </summary>
                        <div class="absolute right-0 z-50 mt-1 w-52 rounded border border-gray-200 bg-white text-sm text-gray-700 shadow-md">
                            <a href="{{ route('riwayat-pengajuan') }}" class="flex items-center justify-between px-4 py-2.5 hover:bg-gray-50">
                                Riwayat Pengajuan
                                @if ($unreadPengajuanCount > 0)
                                    <span class="inline-flex min-w-[1.25rem] items-center justify-center rounded-full bg-red-500 px-1.5 py-0.5 text-[11px] font-bold text-white">
                                        {{ $unreadPengajuanCount > 9 ? '9+' : $unreadPengajuanCount }}
                                    </span>
                                @endif
                            </a>
                            <a href="{{ route('chat') }}" class="flex items-center justify-between px-4 py-2.5 hover:bg-gray-50">
                                Chat BK
                                @if ($unreadChatCount > 0)
                                    <span class="inline-flex min-w-[1.25rem] items-center justify-center rounded-full bg-red-500 px-1.5 py-0.5 text-[11px] font-bold text-white">
                                        {{ $unreadChatCount > 9 ? '9+' : $unreadChatCount }}
                                    </span>
                                @endif
                            </a>
                            <a href="{{ route('password.edit') }}" class="block px-4 py-2.5 hover:bg-gray-50">Ganti Password</a>
                            <form method="POST" action="{{ route('logout') }}" class="border-t border-gray-100">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2.5 text-left text-red-600 hover:bg-red-50">Logout</button>
                            </form>
                        </div>
                    </details>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded border border-white/30 px-4 py-2 text-sm font-medium text-white transition-colors hover:border-amber-400 hover:text-amber-400">
                        Login Siswa
                    </a>
                @endauth
            </div>

            <details class="relative md:hidden">
                <summary class="relative flex cursor-pointer list-none items-center rounded border border-white/30 p-2 [&::-webkit-details-marker]:hidden">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    @if ($unreadTotalCount > 0)
                        <span class="absolute -right-1 -top-1 flex h-3 w-3">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex h-3 w-3 rounded-full bg-red-500"></span>
                        </span>
                    @endif
                </summary>
                <div class="absolute right-0 z-50 mt-1 w-64 rounded border border-gray-200 bg-white text-sm text-gray-700 shadow-md">
                    <nav class="flex flex-col border-b border-gray-100 py-1 font-medium">
                        @foreach ($navLinks as $link)
                            <a href="{{ route($link['route']) }}"
                               class="border-l-4 px-4 py-2.5 hover:bg-gray-50 {{ request()->routeIs($link['match'] ?? $link['route']) ? 'border-amber-400 bg-amber-50 text-amber-700' : 'border-transparent' }}">
                                {{ $link['label'] }}
                            </a>
                        @endforeach
                    </nav>

                    <div class="py-1">
                        @auth('siswa')
                            <p class="px-4 py-1.5 text-xs text-gray-400">{{ $siswaAktif->nama }}</p>
                            <a href="{{ route('riwayat-pengajuan') }}" class="flex items-center justify-between px-4 py-2.5 hover:bg-gray-50">
                                Riwayat Pengajuan
                                @if ($unreadPengajuanCount > 0)
                                    <span class="inline-flex min-w-[1.25rem] items-center justify-center rounded-full bg-red-500 px-1.5 py-0.5 text-[11px] font-bold text-white">
                                        {{ $unreadPengajuanCount > 9 ? '9+' : $unreadPengajuanCount }}
                                    </span>
                                @endif
                            </a>
                            <a href="{{ route('chat') }}" class="flex items-center justify-between px-4 py-2.5 hover:bg-gray-50">
                                Chat BK
                                @if ($unreadChatCount > 0)
                                    <span class="inline-flex min-w-[1.25rem] items-center justify-center rounded-full bg-red-500 px-1.5 py-0.5 text-[11px] font-bold text-white">
                                        {{ $unreadChatCount > 9 ? '9+' : $unreadChatCount }}
                                    </span>
                                @endif
                            </a>
                            <a href="{{ route('password.edit') }}" class="block px-4 py-2.5 hover:bg-gray-50">Ganti Password</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2.5 text-left text-red-600 hover:bg-red-50">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="block px-4 py-2.5 font-semibold text-emerald-800 hover:bg-gray-50">Login Siswa</a>
                        @endauth
                    </div>
                </div>
            </details>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-emerald-950 text-gray-300">
        <div class="mx-auto max-w-6xl px-6 py-8 text-sm">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                <div class="flex items-start gap-3">
                    <x-school-logo class="h-14 w-14" />
                    <div>
                        <p class="font-semibold text-white">{{ config('app.name') }}</p>
                        <p class="mt-1 text-gray-400">Unit Bimbingan &amp; Konseling</p>
                    </div>
                </div>
                <div>
                    <p class="font-semibold text-white">Kontak</p>
                    <p class="mt-1 text-gray-400">Jorong Ampang Gadang, Kec. Guguak, Kab. Lima Puluh Kota, Sumbar</p>
                    <p class="text-gray-400">Telp/WA: 0812-xxxx-xxxx</p>
                    <p class="text-gray-400">Email: smknguguak02@gmail.com</p>
                </div>
                <div>
                    <p class="font-semibold text-white">Jam Layanan BK</p>
                    <p class="mt-1 text-gray-400">Senin&ndash;Jumat, 07.30&ndash;15.00 WIB</p>
                </div>
            </div>
            <p class="mt-6 border-t border-emerald-900 pt-4 text-xs text-gray-500">
                &copy; {{ now()->year }} {{ config('app.name') }}. Semua hak cipta dilindungi.
            </p>
        </div>
    </footer>

</body>
</html>
