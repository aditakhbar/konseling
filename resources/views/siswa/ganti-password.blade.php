@extends('layouts.frontend')

@section('title', 'Ganti Password')

@section('content')

    <section class="mx-auto max-w-md px-6 py-16">
        <h1 class="text-2xl font-bold text-gray-900">Ganti Password</h1>

        @if (session('status'))
            <div class="mt-6 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if (session('warning'))
            <div class="mt-6 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                {{ session('warning') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                <p class="font-semibold">Mohon periksa kembali isian Anda:</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-5 rounded-2xl border border-gray-200 bg-white p-8 shadow-sm">
            @csrf
            @method('PUT')

            @unless ($wajibGantiPertamaKali)
                <div>
                    <label for="password_saat_ini" class="block text-sm font-medium text-gray-700">Password Saat Ini</label>
                    <input type="password" name="password_saat_ini" id="password_saat_ini" required
                           class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
            @endunless

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password Baru</label>
                <input type="password" name="password" id="password" required
                       class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Ulangi Password Baru</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                       class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <button type="submit"
                    class="w-full rounded-lg bg-emerald-600 px-6 py-3 font-semibold text-white shadow hover:bg-emerald-500">
                Simpan Password Baru
            </button>
        </form>
    </section>

@endsection
