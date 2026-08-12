<?php

namespace App\Filament\Resources\Artikels\Tables;

use App\Models\Artikel;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ArtikelsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('gambar_sampul')
                    ->disk('public')
                    ->label('')
                    ->square(),
                TextColumn::make('judul')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                TextColumn::make('penulis')
                    ->placeholder('-'),
                TextColumn::make('status')
                    ->badge()
                    // status='published' tidak berarti sudah live — bisa saja
                    // masih terjadwal di masa depan (lihat Artikel::isPublished()).
                    ->formatStateUsing(fn (Artikel $record): string => match (true) {
                        $record->status !== 'published' => 'Draft',
                        $record->isPublished() => 'Terbit',
                        default => 'Terjadwal',
                    })
                    ->color(fn (Artikel $record): string => match (true) {
                        $record->status !== 'published' => 'gray',
                        $record->isPublished() => 'success',
                        default => 'warning',
                    }),
                TextColumn::make('published_at')
                    ->label('Diterbitkan')
                    ->dateTime('d M Y, H:i')
                    ->placeholder('-')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Terbit',
                    ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
