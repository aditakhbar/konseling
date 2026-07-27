<?php

namespace App\Filament\Resources\PengajuanKonselings\Tables;

use App\Filament\Resources\PengajuanKonselings\PengajuanKonselingActions;
use App\Models\KategoriMasalah;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PengajuanKonselingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nisn')
                    ->label('NISN')
                    ->searchable(),
                TextColumn::make('kelas')
                    ->searchable(),
                TextColumn::make('kategori_masalah')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                TextColumn::make('kontak_wa')
                    ->label('No. WhatsApp'),
                TextColumn::make('jadwal_diinginkan')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('-'),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'baru' => 'Baru',
                        'diproses' => 'Diproses',
                        'ditindaklanjuti' => 'Ditindaklanjuti',
                        'ditolak' => 'Ditolak',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'baru' => 'danger',
                        'diproses' => 'warning',
                        'ditindaklanjuti' => 'success',
                        'ditolak' => 'gray',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')
                    ->label('Diajukan')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'baru' => 'Baru',
                        'diproses' => 'Diproses',
                        'ditindaklanjuti' => 'Ditindaklanjuti',
                        'ditolak' => 'Ditolak',
                    ]),
                SelectFilter::make('kategori_masalah')
                    ->options(fn (): array => KategoriMasalah::orderBy('nama')->pluck('nama', 'nama')->map(fn (string $nama): string => ucfirst($nama))->all()),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                PengajuanKonselingActions::tindakLanjuti(),
                PengajuanKonselingActions::tolak(),
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
