<?php

namespace App\Filament\Widgets;

use App\Models\Konselor;
use App\Models\PengajuanKonseling;
use App\Models\SesiKonseling;
use App\Models\Siswa;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RingkasanStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $pengajuanBaru = PengajuanKonseling::where('status', 'baru')->count();

        return [
            Stat::make('Pengajuan Baru', $pengajuanBaru)
                ->description($pengajuanBaru > 0 ? 'Menunggu ditindaklanjuti' : 'Semua sudah ditindaklanjuti')
                ->color($pengajuanBaru > 0 ? 'danger' : 'success'),
            Stat::make(
                'Sesi Konseling Bulan Ini',
                SesiKonseling::whereMonth('jadwal', now()->month)
                    ->whereYear('jadwal', now()->year)
                    ->count()
            ),
            Stat::make('Total Siswa', Siswa::count()),
            Stat::make('Total Konselor', Konselor::count()),
        ];
    }
}
