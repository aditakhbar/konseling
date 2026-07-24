<?php

namespace App\Filament\Resources\Pelanggarans\Tables;

use App\Filament\Resources\SuratPanggilans\SuratPanggilanResource;
use App\Models\Pelanggaran;
use App\Models\SuratPanggilan;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\QueryException;

class PelanggaransTable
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
                TextColumn::make('tanggal_kejadian')
                    ->date()
                    ->sortable(),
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
                    ->label('Poin')
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state >= 50 => 'danger',
                        $state >= 25 => 'warning',
                        default => 'success',
                    })
                    ->sortable(),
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
                TextColumn::make('deskripsi')
                    ->limit(50)
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('kategori')
                    ->options([
                        'ringan' => 'Ringan',
                        'sedang' => 'Sedang',
                        'berat' => 'Berat',
                    ]),
                SelectFilter::make('status')
                    ->options([
                        'baru' => 'Baru',
                        'diproses' => 'Diproses',
                        'selesai' => 'Selesai',
                    ]),
            ])
            ->defaultSort('tanggal_kejadian', 'desc')
            ->recordActions([
                Action::make('buatSuratPanggilan')
                    ->label('Buat Surat Panggilan')
                    ->icon(Heroicon::OutlinedEnvelope)
                    ->color('gray')
                    ->action(function (Pelanggaran $record) {
                        // nomor_surat unik di database; kalau dua orang membuat surat
                        // bersamaan, nomor bisa tabrakan, jadi coba ulang beberapa kali.
                        for ($attempt = 1; $attempt <= 5; $attempt++) {
                            try {
                                $surat = SuratPanggilan::create([
                                    'nomor_surat' => 'SP-' . str_pad((string) (SuratPanggilan::max('id') + 1), 3, '0', STR_PAD_LEFT) . '/BK/' . now()->format('Y'),
                                    'siswa_id' => $record->siswa_id,
                                    'konselor_id' => $record->konselor_id,
                                    'pelanggaran_id' => $record->id,
                                    'perihal' => 'Pemanggilan Orang Tua/Wali Terkait Pelanggaran Tata Tertib',
                                    'keterangan' => $record->deskripsi,
                                    'tanggal_surat' => now(),
                                    'status' => 'belum_dikirim',
                                ]);

                                return redirect(SuratPanggilanResource::getUrl('edit', ['record' => $surat]));
                            } catch (QueryException $e) {
                                if ($attempt === 5) {
                                    throw $e;
                                }
                            }
                        }
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
