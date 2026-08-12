<?php

namespace App\Filament\Resources\ChatThreads\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ChatThreadsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                IconColumn::make('has_unread_siswa_messages')
                    ->label('')
                    ->boolean()
                    ->trueIcon('heroicon-s-envelope')
                    ->falseIcon('heroicon-o-envelope-open')
                    ->trueColor('danger')
                    ->falseColor('gray')
                    ->tooltip(fn (bool $state): string => $state ? 'Ada pesan siswa belum dibaca' : 'Semua pesan sudah dibaca'),
                TextColumn::make('siswa.nama')
                    ->label('Siswa')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('konselor.nama')
                    ->label('Konselor')
                    ->placeholder('Belum ditangani'),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'baru' => 'Baru',
                        'ditangani' => 'Ditangani',
                        'selesai' => 'Selesai',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'baru' => 'danger',
                        'ditangani' => 'warning',
                        'selesai' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('messages_count')
                    ->label('Jumlah Pesan'),
                TextColumn::make('last_message_at')
                    ->label('Pesan Terakhir')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('last_message_at', 'desc')
            ->recordActions([
                EditAction::make()
                    ->label('Buka Chat'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
