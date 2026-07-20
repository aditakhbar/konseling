<?php

namespace App\Filament\Widgets;

use App\Models\SesiKonseling;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class SesiPerBulanChart extends ChartWidget
{
    protected ?string $heading = 'Sesi Konseling per Bulan (6 Bulan Terakhir)';

    protected function getData(): array
    {
        $bulanBerjalan = collect(range(5, 0))
            ->map(fn (int $i): Carbon => now()->subMonths($i)->startOfMonth());

        $jumlah = $bulanBerjalan->map(
            fn (Carbon $bulan): int => SesiKonseling::whereMonth('jadwal', $bulan->month)
                ->whereYear('jadwal', $bulan->year)
                ->count()
        );

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Sesi',
                    'data' => $jumlah->values()->all(),
                ],
            ],
            'labels' => $bulanBerjalan->map(fn (Carbon $bulan): string => $bulan->translatedFormat('M Y'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
