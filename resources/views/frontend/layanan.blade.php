@extends('layouts.frontend')

@section('title', 'Layanan &amp; Pengajuan Konseling')

@section('content')

    <section class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-2xl items-center gap-4 px-6 py-8">
            <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-6 w-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5v4.5a2.25 2.25 0 01-2.25 2.25h-10.5a2.25 2.25 0 01-2.25-2.25v-10.5a2.25 2.25 0 012.25-2.25h4.5" />
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-bold text-gray-900">Ajukan Konseling</h1>
                <p class="text-sm text-gray-500">Guru BK akan menghubungi Anda lewat WhatsApp untuk penjadwalan.</p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-2xl px-6 py-16">

        @if (session('status'))
            <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                <p class="font-semibold">Mohon periksa kembali isian Anda:</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-6 rounded-lg border border-gray-200 bg-gray-50 p-4 text-sm text-gray-700">
            Mengajukan sebagai: <span class="font-semibold">{{ $siswa->nama }}</span>
            ({{ $siswa->nisn }}) &mdash; Kelas {{ $siswa->kelas?->nama_kelas ?? '-' }}
        </div>

        <div class="mb-6 flex gap-3 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5 flex-shrink-0">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 4.556-3.03 8.25-6.75 9.75L12 22.5l-2.25-.75C6.03 20.25 3 16.556 3 12V6.75l9-3.75 9 3.75V12z" />
            </svg>
            <p>
                <span class="font-semibold">Kerahasiaan terjamin.</span>
                Keluhan yang Anda tulis hanya dapat dilihat oleh tim Guru BK, sesuai kode etik bimbingan
                 konseling. Informasi ini tidak dibagikan ke pihak lain, kecuali menyangkut keselamatan
                Anda yang mengharuskan pelibatan pihak lain.
            </p>
        </div>

        <form method="POST" action="{{ route('layanan.simpan') }}" class="space-y-5 rounded-2xl border border-gray-200 bg-white p-8 shadow-sm">
            @csrf

            <div>
                <label for="kategori_masalah" class="block text-sm font-medium text-gray-700">Kategori Masalah</label>
                <select name="kategori_masalah" id="kategori_masalah" required
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori }}" @selected(old('kategori_masalah') === $kategori)>{{ ucfirst($kategori) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="keluhan" class="block text-sm font-medium text-gray-700">Keluhan / Hal yang Ingin Dibicarakan</label>
                <textarea name="keluhan" id="keluhan" rows="4" required
                          class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('keluhan') }}</textarea>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="kontak_wa" class="block text-sm font-medium text-gray-700">No. WhatsApp</label>
                    <input type="text" name="kontak_wa" id="kontak_wa" value="{{ old('kontak_wa') }}" required
                           class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="jadwal_diinginkan" class="block text-sm font-medium text-gray-700">Jadwal yang Diinginkan (opsional)</label>
                    <input type="datetime-local" name="jadwal_diinginkan" id="jadwal_diinginkan" value="{{ old('jadwal_diinginkan') }}"
                           class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
            </div>

            <button type="submit"
                    class="w-full rounded-lg bg-emerald-600 px-6 py-3 font-semibold text-white shadow hover:bg-emerald-500">
                Kirim Pengajuan
            </button>
        </form>
    </section>

@endsection
