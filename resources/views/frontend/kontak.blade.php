@extends('layouts.frontend')

@section('title', 'Kontak')

@section('content')

    <section class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center gap-4 px-6 py-8">
            <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-6 w-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.362-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-bold text-gray-900">Kontak Bimbingan &amp; Konseling</h1>
                <p class="text-sm text-gray-500">Ada pertanyaan seputar layanan BK? Sampaikan lewat kontak di bawah ini.</p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-6 py-14">
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="font-semibold text-gray-900">Alamat</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Jorong Ampang Gadang, Kec. Guguak, Kab. Lima Puluh Kota, Sumatera Barat
                </p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="font-semibold text-gray-900">Telp / WhatsApp</h2>
                <p class="mt-2 text-sm text-gray-600">0812-xxxx-xxxx</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="font-semibold text-gray-900">Email</h2>
                <p class="mt-2 text-sm text-gray-600">smknguguak02@gmail.com</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="font-semibold text-gray-900">Jam Layanan BK</h2>
                <p class="mt-2 text-sm text-gray-600">Senin&ndash;Jumat, 07.30&ndash;15.00 WIB</p>
            </div>
        </div>

        <div class="mt-10 overflow-hidden rounded-2xl border border-gray-200">
            <iframe
                src="https://maps.google.com/maps?q=SMKN%202%20Guguak%2C%20Ampang%20Gadang%2C%20Lima%20Puluh%20Kota&t=&z=14&ie=UTF8&iwloc=&output=embed"
                class="h-80 w-full border-0"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </section>

    <section class="bg-gray-100">
        <div class="mx-auto max-w-3xl px-6 py-14">
            <h2 class="text-center text-2xl font-bold text-gray-900">Pertanyaan yang Sering Diajukan</h2>

            <div class="mt-8 space-y-3">
                <details class="group rounded-lg border border-gray-200 bg-white p-4 open:shadow-sm">
                    <summary class="cursor-pointer font-medium text-gray-900 marker:content-none">
                        Apakah konseling di sekolah ini bersifat rahasia?
                    </summary>
                    <p class="mt-2 text-sm text-gray-600">
                        Ya. Semua informasi yang dibagikan siswa saat sesi konseling dijaga
                        kerahasiaannya oleh Guru BK, kecuali menyangkut keselamatan siswa
                        yang mengharuskan pelibatan pihak lain.
                    </p>
                </details>

                <details class="group rounded-lg border border-gray-200 bg-white p-4 open:shadow-sm">
                    <summary class="cursor-pointer font-medium text-gray-900 marker:content-none">
                        Bagaimana cara mengajukan sesi konseling?
                    </summary>
                    <p class="mt-2 text-sm text-gray-600">
                        Isi formulir pada halaman <a href="{{ route('layanan') }}" class="text-emerald-700 underline">Layanan</a>,
                        Guru BK akan menghubungi melalui WhatsApp untuk penjadwalan.
                    </p>
                </details>

                <details class="group rounded-lg border border-gray-200 bg-white p-4 open:shadow-sm">
                    <summary class="cursor-pointer font-medium text-gray-900 marker:content-none">
                        Apakah orang tua akan diberi tahu jika anak melakukan konseling?
                    </summary>
                    <p class="mt-2 text-sm text-gray-600">
                        Tidak secara otomatis. Orang tua akan dihubungi bila Guru BK menilai
                        perlu keterlibatan mereka, misalnya untuk kasus yang membutuhkan
                        pendampingan lebih lanjut (home visit).
                    </p>
                </details>

                <details class="group rounded-lg border border-gray-200 bg-white p-4 open:shadow-sm">
                    <summary class="cursor-pointer font-medium text-gray-900 marker:content-none">
                        Siapa saja yang bisa mengajukan konseling?
                    </summary>
                    <p class="mt-2 text-sm text-gray-600">
                        Seluruh siswa aktif dapat mengajukan konseling individu, kelompok,
                        maupun bimbingan karier kapan saja selama jam layanan BK.
                    </p>
                </details>

                <details class="group rounded-lg border border-gray-200 bg-white p-4 open:shadow-sm">
                    <summary class="cursor-pointer font-medium text-gray-900 marker:content-none">
                        Bagaimana cara melihat riwayat pengajuan konseling saya?
                    </summary>
                    <p class="mt-2 text-sm text-gray-600">
                        Login ke akun siswa, lalu buka menu <strong>Riwayat Pengajuan</strong>
                        untuk memantau status pengajuan dan jadwal sesi yang sudah
                        ditindaklanjuti Guru BK.
                    </p>
                </details>
            </div>
        </div>
    </section>

@endsection
