@extends('layouts.frontend')

@section('title', 'Beranda')

@section('content')

    <section class="bg-gradient-to-b from-slate-900 to-slate-800 text-white">
        <div class="mx-auto max-w-6xl px-6 py-20 text-center">
            <p class="text-sm font-semibold uppercase tracking-widest text-emerald-400">
                {{ config('app.name') }}
            </p>
            <h1 class="mt-3 text-3xl font-bold sm:text-4xl">
                Layanan Bimbingan &amp; Konseling
            </h1>
            <p class="mx-auto mt-4 max-w-2xl text-slate-300">
                Mendampingi siswa dalam pengembangan pribadi, sosial, akademik, dan karier
                menuju masa depan yang lebih baik.
            </p>
            <a href="{{ route('profil') }}"
               class="mt-8 inline-block rounded-lg bg-emerald-600 px-6 py-3 font-semibold text-white shadow hover:bg-emerald-500">
                Kenali Tim BK Kami
            </a>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-6 py-16">
        <h2 class="text-center text-2xl font-bold text-slate-900">Layanan Kami</h2>
        <p class="mx-auto mt-2 max-w-xl text-center text-slate-500">
            Beberapa bentuk layanan bimbingan dan konseling yang tersedia untuk seluruh siswa.
        </p>

        <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                    <span class="text-lg font-bold">1</span>
                </div>
                <h3 class="mt-4 font-semibold text-slate-900">Konseling Individu</h3>
                <p class="mt-2 text-sm text-slate-500">
                    Konsultasi personal dan rahasia dengan guru BK untuk membantu mengatasi
                    permasalahan pribadi, sosial, atau akademik.
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                    <span class="text-lg font-bold">2</span>
                </div>
                <h3 class="mt-4 font-semibold text-slate-900">Bimbingan Klasikal</h3>
                <p class="mt-2 text-sm text-slate-500">
                    Materi bimbingan yang disampaikan langsung di kelas untuk seluruh siswa
                    secara berkala.
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                    <span class="text-lg font-bold">3</span>
                </div>
                <h3 class="mt-4 font-semibold text-slate-900">Konseling Kelompok</h3>
                <p class="mt-2 text-sm text-slate-500">
                    Sesi bimbingan bersama beberapa siswa dengan topik atau kebutuhan yang serupa.
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                    <span class="text-lg font-bold">4</span>
                </div>
                <h3 class="mt-4 font-semibold text-slate-900">Bimbingan Karier</h3>
                <p class="mt-2 text-sm text-slate-500">
                    Pendampingan perencanaan studi lanjut dan kesiapan dunia kerja bagi siswa
                    SMK.
                </p>
            </div>
        </div>
    </section>

    <section class="bg-emerald-700 text-white">
        <div class="mx-auto max-w-4xl px-6 py-14 text-center">
            <h2 class="text-2xl font-bold">Mengapa Bimbingan Konseling Penting?</h2>
            <p class="mt-4 text-emerald-50">
                BK hadir sebagai ruang aman bagi siswa untuk berkembang secara optimal &mdash;
                baik dari sisi akademik, sosial, pribadi, maupun persiapan karier &mdash; dengan
                pendampingan yang suportif dan terjaga kerahasiaannya.
            </p>
        </div>
    </section>

@endsection
