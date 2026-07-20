<?php

namespace App\Filament\Widgets;

use App\Models\SesiKonseling;
use Filament\Widgets\ChartWidget;

class KategoriMasalahChart extends ChartWidget
{
    protected ?string $heading = 'Distribusi Kategori Masalah';

    protected function getData(): array
    {
        $labelByKategori = [
            'akademik' => 'Akademik',
            'pribadi' => 'Pribadi',
            'sosial' => 'Sosial',
            'karir' => 'Karir',
            'lainnya' => 'Lainnya',
        ];

        $jumlahByKategori = SesiKonseling::query()
            ->selectRaw('kategori_masalah, count(*) as total')
            ->groupBy('kategori_masalah')
            ->pluck('total', 'kategori_masalah');

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Sesi',
                    'data' => collect($labelByKategori)
                        ->keys()
                        ->map(fn (string $kategori): int => $jumlahByKategori->get($kategori, 0))
                        ->all(),
                ],
            ],
            'labels' => array_values($labelByKategori),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
