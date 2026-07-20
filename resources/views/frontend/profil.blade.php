@extends('layouts.frontend')

@section('title', 'Profil BK')

@section('content')

    <section class="bg-slate-900 text-white">
        <div class="mx-auto max-w-6xl px-6 py-14 text-center">
            <h1 class="text-3xl font-bold">Profil Bimbingan &amp; Konseling</h1>
            <p class="mx-auto mt-3 max-w-2xl text-slate-300">
                {{ config('app.name') }}
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-4xl px-6 py-14">
        <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-emerald-700">Visi</h2>
                <p class="mt-3 text-sm text-slate-600">
                    {{-- Draft: ganti dengan visi resmi BK sekolah --}}
                    Terwujudnya siswa yang mandiri, berkarakter, dan siap menghadapi tantangan
                    akademik, sosial, maupun dunia kerja melalui layanan bimbingan dan konseling
                    yang profesional.
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-emerald-700">Misi</h2>
                {{-- Draft: ganti dengan misi resmi BK sekolah --}}
                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                    <li>1. Memberikan layanan konseling yang suportif dan rahasia bagi seluruh siswa.</li>
                    <li>2. Membantu siswa mengembangkan potensi pribadi, sosial, dan akademik.</li>
                    <li>3. Mendampingi perencanaan karier dan kesiapan dunia kerja siswa SMK.</li>
                    <li>4. Menjalin kerja sama dengan wali kelas, guru, dan orang tua siswa.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="bg-slate-100">
        <div class="mx-auto max-w-6xl px-6 py-14">
            <h2 class="text-center text-2xl font-bold text-slate-900">Tim Guru BK</h2>
            <p class="mx-auto mt-2 max-w-xl text-center text-slate-500">
                Berikut konselor yang siap membantu dan mendampingi siswa.
            </p>

            @if ($konselors->isEmpty())
                <div class="mx-auto mt-10 max-w-md rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">
                    Data guru BK belum tersedia.
                </div>
            @else
                <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($konselors as $konselor)
                        <div class="rounded-xl border border-slate-200 bg-white p-6 text-center shadow-sm">
                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-xl font-bold text-emerald-700">
                                {{ strtoupper(substr($konselor->nama, 0, 1)) }}
                            </div>
                            <h3 class="mt-4 font-semibold text-slate-900">{{ $konselor->nama }}</h3>
                            <p class="mt-1 text-sm text-emerald-700">
                                {{ $konselor->bidang_keahlian ?? 'Guru BK' }}
                            </p>
                            @if ($konselor->nip)
                                <p class="mt-1 text-xs text-slate-400">NIP. {{ $konselor->nip }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

@endsection
