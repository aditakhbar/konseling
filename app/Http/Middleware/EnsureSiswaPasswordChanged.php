<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSiswaPasswordChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        $siswa = Auth::guard('siswa')->user();

        if ($siswa && $siswa->must_change_password) {
            return redirect()->route('password.edit')
                ->with('warning', 'Anda masih menggunakan password default (NISN). Silakan ganti password Anda terlebih dahulu.');
        }

        return $next($request);
    }
}
