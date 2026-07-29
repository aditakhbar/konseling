<?php

namespace App\Filament\Resources\LoginHistories\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class LoginHistoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('guard')
                    ->label('Jenis Akun')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'web' => 'Staf',
                        'siswa' => 'Siswa',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'web' => 'primary',
                        'siswa' => 'info',
                        default => 'gray',
                    }),
                TextColumn::make('display_name')
                    ->label('Nama')
                    ->placeholder('-'),
                TextColumn::make('identifier')
                    ->label('Email / NISN')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'success' => 'Berhasil',
                        'failed' => 'Gagal',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'success' => 'success',
                        'failed' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('ip_address')
                    ->label('IP Address')
                    ->placeholder('-'),
                TextColumn::make('user_agent')
                    ->label('User Agent')
                    ->limit(60)
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('guard')
                    ->label('Jenis Akun')
                    ->options([
                        'web' => 'Staf',
                        'siswa' => 'Siswa',
                    ]),
                SelectFilter::make('status')
                    ->options([
                        'success' => 'Berhasil',
                        'failed' => 'Gagal',
                    ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
