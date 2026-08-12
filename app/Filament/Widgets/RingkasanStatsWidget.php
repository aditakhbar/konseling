<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Siswas\SiswaResource;
use App\Models\Konselor;
use App\Models\PengajuanKonseling;
use App\Models\SesiKonseling;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;

class RingkasanStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        // Pengajuan baru selalu berupa antrean bersama (belum ada konselor
        // yang menindaklanjuti), jadi ditampilkan utuh untuk semua staf BK —
        // sama seperti PengajuanKonselingResource::getEloquentQuery().
        $pengajuanBaru = PengajuanKonseling::where('status', 'baru')->count();

        $konselorId = auth()->user()?->scopedKonselorId();

        $sesiBulanIni = SesiKonseling::whereMonth('jadwal', now()->month)
            ->whereYear('jadwal', now()->year)
            ->when($konselorId !== null, fn (Builder $query) => $query->where('konselor_id', $konselorId))
            ->count();

        // Pakai scoping yang sama persis dengan SiswaResource (bukan
        // duplikasi whereHas/orWhereHas di sini) supaya kalau aturan
        // visibilitas siswa berubah di sana, widget ini otomatis ikut,
        // tidak diam-diam melenceng.
        $totalSiswa = SiswaResource::getEloquentQuery()->count();

        return [
            Stat::make('Pengajuan Baru', $pengajuanBaru)
                ->description($pengajuanBaru > 0 ? 'Menunggu ditindaklanjuti' : 'Semua sudah ditindaklanjuti')
                ->color($pengajuanBaru > 0 ? 'danger' : 'success'),
            Stat::make('Sesi Konseling Bulan Ini', $sesiBulanIni),
            Stat::make('Total Siswa', $totalSiswa),
            Stat::make('Total Konselor', Konselor::count()),
        ];
    }
}
