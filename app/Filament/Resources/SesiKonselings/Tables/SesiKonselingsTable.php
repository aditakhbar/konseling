<?php

namespace App\Filament\Resources\SesiKonselings\Tables;

use App\Filament\Exports\SesiKonselingExporter;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportAction;
use Filament\Actions\ExportBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SesiKonselingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('siswa.nama')
                    ->label('Siswa')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('konselor.nama')
                    ->label('Konselor')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('jadwal')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('kategori_masalah')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'terjadwal' => 'Terjadwal',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                        'tidak_hadir' => 'Tidak Hadir',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'terjadwal' => 'info',
                        'selesai' => 'success',
                        'dibatalkan' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'terjadwal' => 'Terjadwal',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                        'tidak_hadir' => 'Tidak Hadir',
                    ]),
                SelectFilter::make('kategori_masalah')
                    ->options([
                        'akademik' => 'Akademik',
                        'pribadi' => 'Pribadi',
                        'sosial' => 'Sosial',
                        'karir' => 'Karir',
                        'lainnya' => 'Lainnya',
                    ]),
            ])
            ->defaultSort('jadwal', 'desc')
            ->headerActions([
                ExportAction::make()
                    ->exporter(SesiKonselingExporter::class),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    ExportBulkAction::make()
                        ->exporter(SesiKonselingExporter::class),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
