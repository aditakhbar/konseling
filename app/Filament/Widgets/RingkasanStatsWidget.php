<?php

namespace App\Filament\Widgets;

use App\Models\Konselor;
use App\Models\Pelanggaran;
use App\Models\SesiKonseling;
use App\Models\Siswa;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RingkasanStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Siswa', Siswa::count()),
            Stat::make('Total Konselor', Konselor::count()),
            Stat::make(
                'Sesi Konseling Bulan Ini',
                SesiKonseling::whereMonth('jadwal', now()->month)
                    ->whereYear('jadwal', now()->year)
                    ->count()
            ),
            Stat::make(
                'Kasus/Pelanggaran Bulan Ini',
                Pelanggaran::whereMonth('tanggal_kejadian', now()->month)
                    ->whereYear('tanggal_kejadian', now()->year)
                    ->count()
            ),
        ];
    }
}
