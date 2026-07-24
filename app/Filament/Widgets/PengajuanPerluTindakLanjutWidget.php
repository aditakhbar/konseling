<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\PengajuanKonselings\PengajuanKonselingResource;
use App\Models\PengajuanKonseling;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class PengajuanPerluTindakLanjutWidget extends BaseWidget
{
    protected static ?string $heading = 'Pengajuan Perlu Ditindaklanjuti';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                PengajuanKonseling::query()
                    ->whereIn('status', ['baru', 'diproses'])
                    ->latest()
            )
            ->columns([
                TextColumn::make('nama')
                    ->searchable(),
                TextColumn::make('kategori_masalah')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                TextColumn::make('kontak_wa')
                    ->label('No. WhatsApp'),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'baru' ? 'Baru' : 'Diproses')
                    ->color(fn (string $state): string => $state === 'baru' ? 'danger' : 'warning'),
                TextColumn::make('created_at')
                    ->label('Diajukan')
                    ->since(),
            ])
            ->recordUrl(fn (PengajuanKonseling $record) => PengajuanKonselingResource::getUrl('view', ['record' => $record]))
            ->emptyStateHeading('Tidak ada pengajuan yang perlu ditindaklanjuti')
            ->emptyStateIcon('heroicon-o-check-circle')
            ->paginated(false);
    }
}
