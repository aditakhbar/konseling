@extends('layouts.frontend')

@section('title', 'Kontak')

@section('content')

    <section class="bg-slate-900 text-white">
        <div class="mx-auto max-w-6xl px-6 py-14 text-center">
            <h1 class="text-3xl font-bold">Kontak Bimbingan &amp; Konseling</h1>
            <p class="mx-auto mt-3 max-w-2xl text-slate-300">
                Hubungi kami untuk informasi lebih lanjut seputar layanan BK.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-6 py-14">
        <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-semibold text-slate-900">Alamat</h2>
                <p class="mt-2 text-sm text-slate-600">Jl. Contoh Alamat Sekolah, Guguak</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-semibold text-slate-900">Telp / WhatsApp</h2>
                <p class="mt-2 text-sm text-slate-600">0812-xxxx-xxxx</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-semibold text-slate-900">Jam Layanan BK</h2>
                <p class="mt-2 text-sm text-slate-600">Senin&ndash;Jumat, 07.30&ndash;15.00 WIB</p>
            </div>
        </div>

        <div class="mt-10 overflow-hidden rounded-xl border border-slate-200">
            {{-- Ganti src peta ini dengan lokasi sekolah yang sebenarnya --}}
            <iframe
                src="https://maps.google.com/maps?q=Guguak%2C%20Indonesia&t=&z=13&ie=UTF8&iwloc=&output=embed"
                class="h-80 w-full border-0"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </section>

    <section class="bg-slate-100">
        <div class="mx-auto max-w-3xl px-6 py-14">
            <h2 class="text-center text-2xl font-bold text-slate-900">Pertanyaan yang Sering Diajukan</h2>

            <div class="mt-8 space-y-3">
                <details class="group rounded-lg border border-slate-200 bg-white p-4 open:shadow-sm">
                    <summary class="cursor-pointer font-medium text-slate-900 marker:content-none">
                        Apakah konseling di sekolah ini bersifat rahasia?
                    </summary>
                    <p class="mt-2 text-sm text-slate-600">
                        Ya. Semua informasi yang dibagikan siswa saat sesi konseling dijaga
                        kerahasiaannya oleh Guru BK, kecuali menyangkut keselamatan siswa
                        yang mengharuskan pelibatan pihak lain.
                    </p>
                </details>

                <details class="group rounded-lg border border-slate-200 bg-white p-4 open:shadow-sm">
                    <summary class="cursor-pointer font-medium text-slate-900 marker:content-none">
                        Bagaimana cara mengajukan sesi konseling?
                    </summary>
                    <p class="mt-2 text-sm text-slate-600">
                        Isi formulir pada halaman <a href="{{ route('layanan') }}" class="text-emerald-700 underline">Layanan</a>,
                        Guru BK akan menghubungi melalui WhatsApp untuk penjadwalan.
                    </p>
                </details>

                <details class="group rounded-lg border border-slate-200 bg-white p-4 open:shadow-sm">
                    <summary class="cursor-pointer font-medium text-slate-900 marker:content-none">
                        Apakah orang tua akan diberi tahu jika anak melakukan konseling?
                    </summary>
                    <p class="mt-2 text-sm text-slate-600">
                        Tidak secara otomatis. Orang tua akan dihubungi bila Guru BK menilai
                        perlu keterlibatan mereka, misalnya untuk kasus yang membutuhkan
                        pendampingan lebih lanjut (home visit).
                    </p>
                </details>

                <details class="group rounded-lg border border-slate-200 bg-white p-4 open:shadow-sm">
                    <summary class="cursor-pointer font-medium text-slate-900 marker:content-none">
                        Siapa saja yang bisa mengajukan konseling?
                    </summary>
                    <p class="mt-2 text-sm text-slate-600">
                        Seluruh siswa aktif dapat mengajukan konseling individu, kelompok,
                        maupun bimbingan karier kapan saja selama jam layanan BK.
                    </p>
                </details>

                <details class="group rounded-lg border border-slate-200 bg-white p-4 open:shadow-sm">
                    <summary class="cursor-pointer font-medium text-slate-900 marker:content-none">
                        Bagaimana cara melihat riwayat sesi konseling saya?
                    </summary>
                    <p class="mt-2 text-sm text-slate-600">
                        Silakan tanyakan langsung ke Guru BK di ruang BK atau melalui
                        WhatsApp pada jam layanan.
                    </p>
                </details>
            </div>
        </div>
    </section>

@endsection
