<?php

namespace App\Filament\Resources\Pelanggarans\Tables;

use App\Filament\Exports\PelanggaranExporter;
use App\Models\Pelanggaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportAction;
use Filament\Actions\ExportBulkAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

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
                        'ringan' => 'info',
                        'sedang' => 'warning',
                        'berat' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('deskripsi')
                    ->limit(40),
                TextColumn::make('poin_pelanggaran')
                    ->label('Poin')
                    ->numeric()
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
            ->headerActions([
                ExportAction::make()
                    ->exporter(PelanggaranExporter::class),
            ])
            ->recordActions([
                Action::make('cetakSuratPanggilan')
                    ->label('Cetak Surat Panggilan')
                    ->icon(Heroicon::OutlinedPrinter)
                    ->color('gray')
                    ->action(fn (Pelanggaran $record) => response()->streamDownload(
                        fn () => print(Pdf::loadView('pdf.surat-panggilan', ['pelanggaran' => $record])->output()),
                        "surat-panggilan-{$record->siswa->nama}.pdf"
                    )),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    ExportBulkAction::make()
                        ->exporter(PelanggaranExporter::class),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
