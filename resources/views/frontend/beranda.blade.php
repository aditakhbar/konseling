@extends('layouts.frontend')

@section('title', 'Beranda')

@section('content')

    <section class="relative overflow-hidden border-b-4 border-amber-400 text-white">
        <img src="{{ versioned_asset('images/gedung-sekolah.jpg') }}" alt="Gedung SMK Negeri 2 Guguak"
             class="absolute inset-0 h-full w-full object-cover">
        <div class="absolute inset-0 bg-emerald-950/85"></div>

        <div class="relative mx-auto max-w-6xl px-6 py-24 text-center sm:py-32">
            <h1 class="text-3xl font-bold drop-shadow-sm sm:text-5xl">
                Layanan Bimbingan &amp; Konseling
            </h1>
            <p class="mx-auto mt-4 max-w-2xl text-gray-200">
                Mendampingi siswa dalam pengembangan pribadi, sosial, akademik, dan karier
                menuju masa depan yang lebih baik.
            </p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('layanan') }}"
                   class="inline-block rounded-lg bg-amber-500 px-6 py-3 font-semibold text-emerald-950 shadow hover:bg-amber-400">
                    Ajukan Konseling
                </a>
                <a href="{{ route('profil') }}"
                   class="inline-block rounded-lg border border-white/40 bg-white/10 px-6 py-3 font-semibold text-white backdrop-blur-sm hover:bg-white/20">
                    Kenali Tim BK Kami
                </a>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-6 py-16">
        <h2 class="text-center text-2xl font-bold text-gray-900">Layanan Kami</h2>
        <p class="mx-auto mt-2 max-w-xl text-center text-gray-500">
            Beberapa bentuk layanan bimbingan dan konseling yang tersedia untuk seluruh siswa.
        </p>

        <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                    <span class="text-lg font-bold">1</span>
                </div>
                <h3 class="mt-4 font-semibold text-gray-900">Konseling Individu</h3>
                <p class="mt-2 text-sm text-gray-500">
                    Konsultasi personal dan rahasia dengan guru BK untuk membantu mengatasi
                    permasalahan pribadi, sosial, atau akademik.
                </p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                    <span class="text-lg font-bold">2</span>
                </div>
                <h3 class="mt-4 font-semibold text-gray-900">Bimbingan Klasikal</h3>
                <p class="mt-2 text-sm text-gray-500">
                    Materi bimbingan yang disampaikan langsung di kelas untuk seluruh siswa
                    secara berkala.
                </p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                    <span class="text-lg font-bold">3</span>
                </div>
                <h3 class="mt-4 font-semibold text-gray-900">Konseling Kelompok</h3>
                <p class="mt-2 text-sm text-gray-500">
                    Sesi bimbingan bersama beberapa siswa dengan topik atau kebutuhan yang serupa.
                </p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                    <span class="text-lg font-bold">4</span>
                </div>
                <h3 class="mt-4 font-semibold text-gray-900">Bimbingan Karier</h3>
                <p class="mt-2 text-sm text-gray-500">
                    Pendampingan perencanaan studi lanjut dan kesiapan dunia kerja bagi siswa
                    SMK.
                </p>
            </div>
        </div>
    </section>

    <section class="border-y border-amber-200 bg-amber-50 text-emerald-950">
        <div class="mx-auto max-w-4xl px-6 py-14 text-center">
            <h2 class="text-2xl font-bold">Mengapa Bimbingan Konseling Penting?</h2>
            <p class="mt-4 text-gray-700">
                BK hadir sebagai ruang aman bagi siswa untuk berkembang secara optimal &mdash;
                baik dari sisi akademik, sosial, pribadi, maupun persiapan karier &mdash; dengan
                pendampingan yang suportif dan terjaga kerahasiaannya.
            </p>
        </div>
    </section>

@endsection
