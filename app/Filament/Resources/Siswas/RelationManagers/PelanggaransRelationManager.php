<?php

namespace App\Filament\Resources\Siswas\RelationManagers;

use App\Filament\Concerns\EnforcesOwnKonselorId;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PelanggaransRelationManager extends RelationManager
{
    use EnforcesOwnKonselorId;

    protected static string $relationship = 'pelanggarans';

    protected static ?string $title = 'Pelanggaran';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('konselor_id')
                    ->relationship('konselor', 'nama')
                    ->default(fn () => auth()->user()?->lockedKonselorId())
                    ->disabled(fn () => filled(auth()->user()?->lockedKonselorId()))
                    ->dehydrated()
                    ->searchable()
                    ->preload()
                    ->required(),
                DatePicker::make('tanggal_kejadian')
                    ->required(),
                Select::make('kategori')
                    ->options([
                        'ringan' => 'Ringan',
                        'sedang' => 'Sedang',
                        'berat' => 'Berat',
                    ])
                    ->required(),
                TextInput::make('poin_pelanggaran')
                    ->label('Poin Pelanggaran')
                    ->numeric()
                    ->minValue(0)
                    ->required(),
                Select::make('status')
                    ->options([
                        'baru' => 'Baru',
                        'diproses' => 'Diproses',
                        'selesai' => 'Selesai',
                    ])
                    ->default('baru')
                    ->required(),
                Textarea::make('deskripsi')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('tindak_lanjut')
                    ->label('Tindak Lanjut')
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $konselorId = auth()->user()?->scopedKonselorId();

                if ($konselorId !== null) {
                    $query->where('konselor_id', $konselorId);
                }

                return $query;
            })
            ->recordTitleAttribute('deskripsi')
            ->columns([
                TextColumn::make('tanggal_kejadian')
                    ->date()
                    ->sortable(),
                TextColumn::make('konselor.nama')
                    ->label('Konselor'),
                TextColumn::make('kategori')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'ringan' => 'success',
                        'sedang' => 'warning',
                        'berat' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('poin_pelanggaran')
                    ->label('Poin'),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'baru' => 'Baru',
                        'diproses' => 'Diproses',
                        'selesai' => 'Selesai',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'baru' => 'danger',
                        'diproses' => 'warning',
                        'selesai' => 'success',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('tanggal_kejadian', 'desc')
            ->headerActions([
                CreateAction::make()
                    ->mutateFormDataUsing(fn (array $data): array => $this->overrideKonselorIdWithOwnIfLocked($data)),
            ])
            ->recordActions([
                EditAction::make()
                    ->mutateFormDataUsing(fn (array $data): array => $this->overrideKonselorIdWithOwnIfLocked($data)),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
