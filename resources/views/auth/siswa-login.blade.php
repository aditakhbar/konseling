@extends('layouts.frontend')

@section('title', 'Login Siswa')

@section('content')

    <section class="mx-auto max-w-md px-6 py-16">
        <h1 class="text-2xl font-bold text-gray-900">Login Siswa</h1>
        <p class="mt-2 text-sm text-gray-600">
            Login diperlukan untuk mengajukan konseling. Gunakan NISN sebagai username.
            Password default adalah NISN Anda sendiri.
        </p>

        @if (session('status'))
            <div class="mt-6 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-5 rounded-2xl border border-gray-200 bg-white p-8 shadow-sm">
            @csrf

            <div>
                <label for="nisn" class="block text-sm font-medium text-gray-700">NISN</label>
                <input type="text" name="nisn" id="nisn" value="{{ old('nisn') }}" required autofocus
                       class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                @error('nisn')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" name="password" id="password" required
                       class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="remember" id="remember" value="1" {{ old('remember') ? 'checked' : '' }}
                       class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                <label for="remember" class="text-sm text-gray-700">Ingat saya di perangkat ini</label>
            </div>

            <button type="submit"
                    class="w-full rounded-lg bg-emerald-600 px-6 py-3 font-semibold text-white shadow hover:bg-emerald-500">
                Login
            </button>
        </form>
    </section>

@endsection
