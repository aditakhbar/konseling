<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name')) &mdash; Bimbingan &amp; Konseling</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-800 antialiased">

    <header class="bg-slate-900 text-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
            <a href="{{ route('beranda') }}" class="flex flex-col leading-tight">
                <span class="text-lg font-bold tracking-wide">{{ config('app.name') }}</span>
                <span class="text-xs text-emerald-400">Bimbingan &amp; Konseling</span>
            </a>

            <nav class="flex items-center gap-6 text-sm font-medium">
                <a href="{{ route('beranda') }}"
                   class="hover:text-emerald-400 {{ request()->routeIs('beranda') ? 'text-emerald-400' : 'text-white' }}">
                    Beranda
                </a>
                <a href="{{ route('profil') }}"
                   class="hover:text-emerald-400 {{ request()->routeIs('profil') ? 'text-emerald-400' : 'text-white' }}">
                    Profil BK
                </a>
                <a href="{{ route('layanan') }}"
                   class="hover:text-emerald-400 {{ request()->routeIs('layanan') ? 'text-emerald-400' : 'text-white' }}">
                    Layanan
                </a>
                <a href="{{ route('kontak') }}"
                   class="hover:text-emerald-400 {{ request()->routeIs('kontak') ? 'text-emerald-400' : 'text-white' }}">
                    Kontak
                </a>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-slate-900 text-slate-300">
        <div class="mx-auto max-w-6xl px-6 py-8 text-sm">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                <div>
                    <p class="font-semibold text-white">{{ config('app.name') }}</p>
                    <p class="mt-1 text-slate-400">Unit Bimbingan &amp; Konseling</p>
                </div>
                <div>
                    <p class="font-semibold text-white">Kontak</p>
                    <p class="mt-1 text-slate-400">Jl. Contoh Alamat Sekolah, Guguak</p>
                    <p class="text-slate-400">Telp/WA: 0812-xxxx-xxxx</p>
                </div>
                <div>
                    <p class="font-semibold text-white">Jam Layanan BK</p>
                    <p class="mt-1 text-slate-400">Senin&ndash;Jumat, 07.30&ndash;15.00 WIB</p>
                </div>
            </div>
            <p class="mt-6 border-t border-slate-800 pt-4 text-xs text-slate-500">
                &copy; {{ now()->year }} {{ config('app.name') }}. Semua hak cipta dilindungi.
            </p>
        </div>
    </footer>

</body>
</html>
