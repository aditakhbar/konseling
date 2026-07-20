<?php

namespace App\Filament\Exports;

use App\Models\SesiKonseling;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class SesiKonselingExporter extends Exporter
{
    protected static ?string $model = SesiKonseling::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')
                ->label('ID'),
            ExportColumn::make('siswa.nama')
                ->label('Siswa'),
            ExportColumn::make('konselor.nama')
                ->label('Konselor'),
            ExportColumn::make('jadwal'),
            ExportColumn::make('kategori_masalah'),
            ExportColumn::make('status'),
            ExportColumn::make('catatan'),
            ExportColumn::make('created_at'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your sesi konseling export has completed and ' . Number::format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
