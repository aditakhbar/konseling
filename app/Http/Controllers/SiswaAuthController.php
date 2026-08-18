<?php

namespace App\Http\Controllers;

use Illuminate\Cache\RateLimiter;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SiswaAuthController extends Controller
{
    public function __construct(private readonly RateLimiter $limiter) {}

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::guard('siswa')->check()) {
            return redirect()->route('layanan');
        }

        return view('auth.siswa-login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'nisn' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::lower($credentials['nisn']);

        if ($this->limiter->tooManyAttempts($throttleKey, 5)) {
            $seconds = $this->limiter->availableIn($throttleKey);

            return back()
                ->withInput($request->only('nisn', 'remember'))
                ->withErrors(['nisn' => "Terlalu banyak percobaan login untuk NISN ini. Coba lagi dalam {$seconds} detik."]);
        }

        if (! Auth::guard('siswa')->attempt($credentials, $request->boolean('remember'))) {
            $this->limiter->hit($throttleKey, 60);

            return back()
                ->withInput($request->only('nisn', 'remember'))
                ->withErrors(['nisn' => 'NISN atau password salah.']);
        }

        $this->limiter->clear($throttleKey);

        $request->session()->regenerate();

        return redirect()->intended(route('layanan'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('siswa')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }

    public function editPassword(): View
    {
        $wajibGantiPertamaKali = (bool) Auth::guard('siswa')->user()->must_change_password;

        return view('siswa.ganti-password', compact('wajibGantiPertamaKali'));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $siswa = Auth::guard('siswa')->user();

        // Saat ganti password wajib pertama kali (masih pakai password
        // default = NISN), tidak perlu minta "password saat ini" — siswa
        // baru saja mengetikkannya untuk login, dan NISN bukan rahasia.
        // Untuk ganti password sukarela setelahnya, tetap wajib diisi agar
        // sesi yang dibajak/lupa logout tidak bisa mengambil alih akun
        // tanpa tahu password aslinya.
        $rules = ['password' => ['required', 'string', 'min:8', 'confirmed']];
        if (! $siswa->must_change_password) {
            $rules['password_saat_ini'] = ['required', 'string', 'current_password:siswa'];
        }

        $data = $request->validate($rules);

        // Rotasi remember_token: tanpa ini, cookie "remember me" lama yang
        // masih tersimpan di perangkat lain (mis. komputer sekolah bersama)
        // tetap bisa dipakai auto-login sebagai siswa ini walau passwordnya
        // sudah diganti — termasuk lewat reset paksa Guru BK yang mengizinkan
        // ganti password tanpa password lama (lihat komentar di atas).
        $siswa->update([
            'password' => $data['password'],
            'must_change_password' => false,
            'remember_token' => Str::random(60),
        ]);

        return redirect()->route('layanan')->with('status', 'Password berhasil diganti.');
    }
}
