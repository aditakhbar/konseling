<?php

namespace App\Http\Controllers;

use App\Filament\Resources\PengajuanKonselings\PengajuanKonselingResource;
use App\Models\KategoriMasalah;
use App\Models\Konselor;
use App\Models\PengajuanKonseling;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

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
        ]);
    }

    public function simpanPengajuan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nisn' => ['nullable', 'string', 'max:50'],
            'kelas' => ['nullable', 'string', 'max:100'],
            'kategori_masalah' => ['required', 'string', 'in:'.KategoriMasalah::pluck('nama')->implode(',')],
            'keluhan' => ['required', 'string', 'max:2000'],
            'kontak_wa' => ['required', 'string', 'max:30'],
            'jadwal_diinginkan' => ['nullable', 'date'],
        ]);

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
}
