<?php

namespace App\Filament\Widgets;

use App\Models\Siswa;
use Filament\Widgets\ChartWidget;

class TopSiswaKonsultasiWidget extends ChartWidget
{
    protected ?string $heading = 'Top 5 Siswa - Konsultasi Terbanyak';

    protected function getData(): array
    {
        $siswas = Siswa::withCount('sesiKonselings')
            ->orderByDesc('sesi_konselings_count')
            ->limit(5)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Sesi Konseling',
                    'data' => $siswas->pluck('sesi_konselings_count')->all(),
                ],
            ],
            'labels' => $siswas->pluck('nama')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
