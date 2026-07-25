<?php

namespace App\Filament\Resources\Siswas\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SesiKonselingsRelationManager extends RelationManager
{
    protected static string $relationship = 'sesiKonselings';

    protected static ?string $title = 'Riwayat Konseling';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('konselor_id')
                    ->relationship('konselor', 'nama')
                    ->default(fn () => auth()->user()?->scopedKonselorId())
                    ->disabled(fn () => filled(auth()->user()?->scopedKonselorId()))
                    ->dehydrated()
                    ->searchable()
                    ->preload()
                    ->required(),
                DateTimePicker::make('jadwal')
                    ->native(false)
                    ->displayFormat('d/m/Y H:i:s')
                    ->required(),
                Select::make('kategori_masalah')
                    ->options([
                        'akademik' => 'Akademik',
                        'pribadi' => 'Pribadi',
                        'sosial' => 'Sosial',
                        'karir' => 'Karir',
                        'lainnya' => 'Lainnya',
                    ])
                    ->required(),
                Select::make('status')
                    ->options([
                        'terjadwal' => 'Terjadwal',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                        'tidak_hadir' => 'Tidak Hadir',
                    ])
                    ->default('terjadwal')
                    ->required(),
                Textarea::make('catatan')
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $konselorId = auth()->user()?->scopedKonselorId();

                if ($konselorId) {
                    $query->where('konselor_id', $konselorId);
                }

                return $query;
            })
            ->recordTitleAttribute('kategori_masalah')
            ->columns([
                TextColumn::make('jadwal')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('konselor.nama')
                    ->label('Konselor'),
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
                TextColumn::make('catatan')
                    ->limit(40)
                    ->toggleable(),
            ])
            ->defaultSort('jadwal', 'desc')
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
