<?php

namespace App\Filament\Widgets;

use App\Models\Siswa;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class TopPelanggaranWidget extends TableWidget
{
    protected static ?string $heading = 'Top 5 Siswa - Poin Pelanggaran Tertinggi';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Siswa::query()
                ->withSum('pelanggarans as total_poin', 'poin_pelanggaran')
                ->orderByDesc('total_poin')
                ->limit(5))
            ->paginated(false)
            ->columns([
                TextColumn::make('nama'),
                TextColumn::make('kelas.nama_kelas')
                    ->label('Kelas'),
                TextColumn::make('total_poin')
                    ->label('Total Poin')
                    ->badge()
                    ->color(fn (?int $state): string => match (true) {
                        $state >= 50 => 'danger',
                        $state >= 25 => 'warning',
                        default => 'success',
                    }),
            ]);
    }
}
