<?php

namespace App\Filament\Resources\PengajuanKonselings\Schemas;

use App\Models\PengajuanKonseling;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PengajuanKonselingInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Data Siswa')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('nama')
                                    ->label('Nama'),
                                TextEntry::make('nisn')
                                    ->label('NISN')
                                    ->placeholder('-'),
                                TextEntry::make('kelas')
                                    ->label('Kelas')
                                    ->placeholder('-'),
                            ]),
                    ]),

                Section::make('Detail Pengajuan')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('kategori_masalah')
                                    ->label('Kategori Masalah')
                                    ->badge()
                                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                                TextEntry::make('status')
                                    ->label('Status')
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
                            ]),
                        TextEntry::make('keluhan')
                            ->label('Keluhan / Hal yang Ingin Dibicarakan')
                            ->columnSpanFull(),
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('kontak_wa')
                                    ->label('No. WhatsApp')
                                    ->placeholder('-')
                                    ->url(fn (?string $state): ?string => filled($state)
                                        ? 'https://wa.me/'.preg_replace('/^0/', '62', preg_replace('/\D/', '', $state))
                                        : null)
                                    ->openUrlInNewTab()
                                    ->color('success'),
                                TextEntry::make('jadwal_diinginkan')
                                    ->label('Jadwal yang Diinginkan')
                                    ->dateTime('d M Y, H:i')
                                    ->placeholder('-'),
                            ]),
                        TextEntry::make('created_at')
                            ->label('Diajukan')
                            ->dateTime('d M Y, H:i'),
                    ]),

                Section::make('Tindak Lanjut')
                    ->visible(fn (PengajuanKonseling $record): bool => $record->status === 'ditindaklanjuti' && $record->sesiKonseling !== null)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('sesiKonseling.konselor.nama')
                                    ->label('Konselor'),
                                TextEntry::make('sesiKonseling.jadwal')
                                    ->label('Jadwal Sesi')
                                    ->dateTime('d M Y, H:i'),
                            ]),
                    ]),

                Section::make('Alasan Penolakan')
                    ->visible(fn (PengajuanKonseling $record): bool => $record->status === 'ditolak')
                    ->schema([
                        TextEntry::make('catatan_admin')
                            ->label(false)
                            ->placeholder('Tidak ada catatan.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
