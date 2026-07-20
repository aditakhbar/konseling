@extends('layouts.frontend')

@section('title', 'Layanan &amp; Pengajuan Konseling')

@section('content')

    <section class="bg-gradient-to-b from-slate-900 to-slate-800 text-white">
        <div class="mx-auto max-w-3xl px-6 py-16 text-center">
            <h1 class="text-3xl font-bold sm:text-4xl">Ajukan Konseling</h1>
            <p class="mx-auto mt-4 max-w-xl text-slate-300">
                Isi formulir di bawah ini, Guru BK akan menghubungi Anda melalui WhatsApp
                untuk penjadwalan sesi konseling.
            </p>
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

        <form method="POST" action="{{ route('layanan.simpan') }}" class="space-y-5 rounded-xl border border-slate-200 bg-white p-8 shadow-sm">
            @csrf

            <div>
                <label for="nama" class="block text-sm font-medium text-slate-700">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama') }}" required
                       class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="nisn" class="block text-sm font-medium text-slate-700">NISN (jika ada)</label>
                    <input type="text" name="nisn" id="nisn" value="{{ old('nisn') }}"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="kelas" class="block text-sm font-medium text-slate-700">Kelas</label>
                    <input type="text" name="kelas" id="kelas" value="{{ old('kelas') }}"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
            </div>

            <div>
                <label for="kategori_masalah" class="block text-sm font-medium text-slate-700">Kategori Masalah</label>
                <select name="kategori_masalah" id="kategori_masalah" required
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori }}" @selected(old('kategori_masalah') === $kategori)>{{ ucfirst($kategori) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="keluhan" class="block text-sm font-medium text-slate-700">Keluhan / Hal yang Ingin Dibicarakan</label>
                <textarea name="keluhan" id="keluhan" rows="4" required
                          class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('keluhan') }}</textarea>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="kontak_wa" class="block text-sm font-medium text-slate-700">No. WhatsApp</label>
                    <input type="text" name="kontak_wa" id="kontak_wa" value="{{ old('kontak_wa') }}" required
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="jadwal_diinginkan" class="block text-sm font-medium text-slate-700">Jadwal yang Diinginkan (opsional)</label>
                    <input type="datetime-local" name="jadwal_diinginkan" id="jadwal_diinginkan" value="{{ old('jadwal_diinginkan') }}"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
            </div>

            <button type="submit"
                    class="w-full rounded-lg bg-emerald-600 px-6 py-3 font-semibold text-white shadow hover:bg-emerald-500">
                Kirim Pengajuan
            </button>
        </form>
    </section>

@endsection
