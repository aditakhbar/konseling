<?php

namespace App\Http\Controllers;

use App\Filament\Resources\PengajuanKonselings\PengajuanKonselingResource;
use App\Models\KategoriMasalah;
use App\Models\Konselor;
use App\Models\PengajuanKonseling;
use App\Models\Siswa;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class FrontendController extends Controller
{
    public function beranda(): View
    {
        return view('frontend.beranda');
    }

    public function profil(): View
    {
        return view('frontend.profil', [
            'konselors' => Konselor::orderBy('nama')->get(),
        ]);
    }

    public function layanan(): View
    {
        return view('frontend.layanan', [
            'kategoris' => KategoriMasalah::orderBy('nama')->pluck('nama'),
            'siswa' => Auth::guard('siswa')->user(),
        ]);
    }

    public function simpanPengajuan(Request $request): RedirectResponse
    {
        /** @var Siswa $siswa */
        $siswa = Auth::guard('siswa')->user();

        $data = $request->validate([
            'kategori_masalah' => ['required', 'string', Rule::exists(KategoriMasalah::class, 'nama')],
            'keluhan' => ['required', 'string', 'max:2000'],
            'kontak_wa' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{8,30}$/'],
            'jadwal_diinginkan' => ['nullable', 'date'],
        ]);

        $data['nama'] = $siswa->nama;
        $data['nisn'] = $siswa->nisn;
        $data['kelas'] = $siswa->kelas?->nama_kelas;
        $data['siswa_id'] = $siswa->id;

        PengajuanKonseling::create($data);

        $penerima = User::whereHas('roles', fn ($query) => $query->whereIn('name', ['Admin', 'Guru BK']))->get();

        if ($penerima->isNotEmpty()) {
            Notification::make()
                ->title('Pengajuan konseling baru')
                ->body("{$data['nama']} mengajukan konseling ({$data['kategori_masalah']}).")
                ->icon('heroicon-o-inbox')
                ->actions([
                    Action::make('lihat')
                        ->label('Lihat')
                        ->url(PengajuanKonselingResource::getUrl('index'))
                        ->button(),
                ])
                ->sendToDatabase($penerima);
        }

        return redirect()
            ->route('layanan')
            ->with('status', 'Pengajuan konseling Anda telah diterima. Guru BK akan menghubungi Anda melalui WhatsApp untuk penjadwalan.');
    }

    public function kontak(): View
    {
        return view('frontend.kontak');
    }

    public function riwayatPengajuan(): View
    {
        /** @var Siswa $siswa */
        $siswa = Auth::guard('siswa')->user();

        $pengajuans = $siswa->pengajuanKonselings()
            ->with('sesiKonseling.konselor')
            ->latest()
            ->get();

        $siswa->pengajuanKonselings()->whereNull('siswa_read_at')->update(['siswa_read_at' => now()]);

        return view('frontend.riwayat-pengajuan', [
            'pengajuans' => $pengajuans,
        ]);
    }
}
