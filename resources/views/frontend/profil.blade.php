@extends('layouts.frontend')

@section('title', 'Profil BK')

@section('content')

    <section class="bg-gradient-to-br from-emerald-50 via-white to-amber-50">
        <div class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-10 px-6 py-16 md:grid-cols-2">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-emerald-700">Tentang Kami</p>
                <h1 class="mt-2 text-3xl font-bold text-gray-900 sm:text-4xl">Profil Bimbingan &amp; Konseling</h1>
                <p class="mt-4 text-gray-600">
                    {{ config('app.name') }} &mdash; Jorong Ampang Gadang, Kec. Guguak, Kab. Lima Puluh Kota, Sumatera Barat.
                    Mengenal lebih dekat sekolah dan tim Guru BK yang siap mendampingi siswa.
                </p>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
                    <p class="text-3xl font-bold text-emerald-700">{{ $konselors->count() }}</p>
                    <p class="mt-1 text-sm text-gray-500">Guru BK Aktif</p>
                </div>
                <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm">
                    <p class="text-3xl font-bold text-amber-600">5</p>
                    <p class="mt-1 text-sm text-gray-500">Program Keahlian</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-5xl px-6 py-14">
        <h2 class="text-center text-2xl font-bold text-gray-900">Tentang Sekolah</h2>

        <div class="mt-6 grid grid-cols-1 items-center gap-8 md:grid-cols-2">
            <img src="{{ versioned_asset('images/gedung-sekolah.jpg') }}" alt="Gedung SMK Negeri 2 Guguak"
                 class="aspect-video w-full rounded-2xl object-cover shadow-lg">

            <div>
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <p class="text-sm italic text-gray-600">
                        &ldquo;Menjadikan SMK Negeri 2 Guguak sebagai pencetak Sumber Daya Manusia Profesional
                        dalam bidang Teknologi Informasi dan Komunikasi yang mampu menghadapi era global
                        berdasarkan IPTEK dan IMTAQ.&rdquo;
                    </p>
                    <p class="mt-2 text-xs font-semibold uppercase tracking-wide text-gray-400">Visi Sekolah</p>
                </div>

                <div class="mt-6">
                    <p class="text-sm font-semibold text-gray-900">Program Keahlian</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach (['Multimedia', 'Teknik Komputer dan Jaringan', 'Rekayasa Perangkat Lunak', 'Otomatisasi Tata Kelola Perkantoran', 'Akuntansi dan Keuangan Lembaga'] as $jurusan)
                            <span class="rounded-full bg-amber-100 px-4 py-1.5 text-sm font-medium text-amber-800">
                                {{ $jurusan }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-4xl px-6 pb-14">
        <h2 class="text-center text-2xl font-bold text-gray-900">Visi &amp; Misi Layanan BK</h2>

        <div class="mt-6 grid grid-cols-1 gap-8 md:grid-cols-2">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-emerald-700">Visi</h3>
                <p class="mt-3 text-sm text-gray-600">
                    Terwujudnya siswa yang mandiri, berkarakter, dan siap menghadapi tantangan
                    akademik, sosial, maupun dunia kerja melalui layanan bimbingan dan konseling
                    yang profesional.
                </p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-emerald-700">Misi</h3>
                <ul class="mt-3 space-y-2 text-sm text-gray-600">
                    <li>1. Memberikan layanan konseling yang suportif dan rahasia bagi seluruh siswa.</li>
                    <li>2. Membantu siswa mengembangkan potensi pribadi, sosial, dan akademik.</li>
                    <li>3. Mendampingi perencanaan karier dan kesiapan dunia kerja siswa SMK.</li>
                    <li>4. Menjalin kerja sama dengan wali kelas, guru, dan orang tua siswa.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="bg-gray-100">
        <div class="mx-auto max-w-6xl px-6 py-14">
            <h2 class="text-center text-2xl font-bold text-gray-900">Tim Guru BK</h2>
            <p class="mx-auto mt-2 max-w-xl text-center text-gray-500">
                Berikut konselor yang siap membantu dan mendampingi siswa.
            </p>

            @if ($konselors->isEmpty())
                <div class="mx-auto mt-10 max-w-md rounded-2xl border border-dashed border-gray-300 bg-white p-8 text-center text-gray-500">
                    Data guru BK belum tersedia.
                </div>
            @else
                <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($konselors as $konselor)
                        <div class="rounded-2xl border border-gray-200 bg-white p-6 text-center shadow-sm">
                            @if ($konselor->foto_url)
                                <img src="{{ $konselor->foto_url }}" alt="Foto {{ $konselor->nama }}"
                                     class="mx-auto h-16 w-16 rounded-full object-cover">
                            @else
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-xl font-bold text-emerald-700">
                                    {{ strtoupper(substr($konselor->nama, 0, 1)) }}
                                </div>
                            @endif
                            <h3 class="mt-4 font-semibold text-gray-900">{{ $konselor->nama }}</h3>
                            @if ($konselor->nip)
                                <p class="mt-1 text-xs text-gray-400">NIP. {{ $konselor->nip }}</p>
                            @endif
                            @if ($konselor->jadwal)
                                <p class="mt-2 inline-block rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">
                                    {{ $konselor->jadwal }}
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

@endsection
