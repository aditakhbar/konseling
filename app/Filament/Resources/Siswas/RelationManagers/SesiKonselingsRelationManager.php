<?php

namespace App\Filament\Resources\Siswas\RelationManagers;

use App\Filament\Concerns\EnforcesOwnKonselorId;
use App\Models\KategoriMasalah;
use App\Models\SesiKonseling;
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
    use EnforcesOwnKonselorId;

    protected static string $relationship = 'sesiKonselings';

    protected static ?string $title = 'Riwayat Konseling';

    // Sengaja dibiarkan read-only default Filament di halaman View: Sesi
    // Konseling seharusnya muncul dari Pengajuan Konseling siswa yang
    // ditindaklanjuti (lihat PengajuanKonselingActions), bukan dibuat bebas
    // oleh Guru BK langsung dari profil siswa.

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
                DateTimePicker::make('jadwal')
                    ->native(false)
                    ->displayFormat('d/m/Y H:i:s')
                    ->required(),
                Select::make('kategori_masalah')
                    ->options(function (?SesiKonseling $record): array {
                        $options = KategoriMasalah::orderBy('nama')->pluck('nama', 'nama')->map(fn (string $nama): string => ucfirst($nama))->all();

                        // sesi_konselings.kategori_masalah cuma string bebas
                        // (bukan FK ke kategori_masalahs) — kalau kategori asli
                        // record ini sudah di-rename/dihapus di data master,
                        // tetap sertakan nilai lamanya di opsi supaya field
                        // required ini tidak kehilangan nilai saat form dibuka.
                        if ($record !== null && filled($record->kategori_masalah) && ! isset($options[$record->kategori_masalah])) {
                            $options[$record->kategori_masalah] = ucfirst($record->kategori_masalah).' (kategori sudah tidak tersedia)';
                        }

                        return $options;
                    })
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
            ->modifyQueryUsing(fn (Builder $query) => $query->visibleToScopedKonselor())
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
