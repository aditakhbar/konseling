<?php

namespace App\Filament\Resources\PengajuanKonselings\Tables;

use App\Models\KategoriMasalah;
use App\Models\Kelas;
use App\Models\Konselor;
use App\Models\PengajuanKonseling;
use App\Models\SesiKonseling;
use App\Models\Siswa;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;

class PengajuanKonselingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nisn')
                    ->searchable(),
                TextColumn::make('kelas')
                    ->searchable(),
                TextColumn::make('kategori_masalah')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                TextColumn::make('kontak_wa')
                    ->label('No. WhatsApp'),
                TextColumn::make('jadwal_diinginkan')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('-'),
                TextColumn::make('status')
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
                TextColumn::make('created_at')
                    ->label('Diajukan')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'baru' => 'Baru',
                        'diproses' => 'Diproses',
                        'ditindaklanjuti' => 'Ditindaklanjuti',
                        'ditolak' => 'Ditolak',
                    ]),
                SelectFilter::make('kategori_masalah')
                    ->options(fn (): array => KategoriMasalah::orderBy('nama')->pluck('nama', 'nama')->map(fn (string $nama): string => ucfirst($nama))->all()),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                Action::make('tindakLanjuti')
                    ->label('Tindak Lanjuti')
                    ->icon(Heroicon::OutlinedArrowRightCircle)
                    ->color('success')
                    ->visible(fn (PengajuanKonseling $record) => in_array($record->status, ['baru', 'diproses']))
                    ->schema([
                        Select::make('siswa_id')
                            ->label('Siswa Terdaftar')
                            ->options(fn () => Siswa::orderBy('nama')->pluck('nama', 'id'))
                            ->searchable()
                            ->live()
                            ->helperText('Kosongkan jika siswa belum terdaftar, lalu isi data siswa baru di bawah.'),
                        TextInput::make('siswa_nama')
                            ->label('Nama Siswa Baru')
                            ->default(fn (PengajuanKonseling $record) => $record->nama)
                            ->required(fn (Get $get) => blank($get('siswa_id')))
                            ->visible(fn (Get $get) => blank($get('siswa_id'))),
                        TextInput::make('siswa_nisn')
                            ->label('NISN')
                            ->default(fn (PengajuanKonseling $record) => $record->nisn)
                            ->required(fn (Get $get) => blank($get('siswa_id')))
                            ->visible(fn (Get $get) => blank($get('siswa_id'))),
                        Select::make('siswa_jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->options(['L' => 'Laki-laki', 'P' => 'Perempuan'])
                            ->required(fn (Get $get) => blank($get('siswa_id')))
                            ->visible(fn (Get $get) => blank($get('siswa_id'))),
                        Select::make('siswa_kelas_id')
                            ->label('Kelas')
                            ->options(fn () => Kelas::orderBy('nama_kelas')->pluck('nama_kelas', 'id'))
                            ->searchable()
                            ->required(fn (Get $get) => blank($get('siswa_id')))
                            ->visible(fn (Get $get) => blank($get('siswa_id'))),
                        Select::make('konselor_id')
                            ->label('Konselor')
                            ->options(fn () => Konselor::orderBy('nama')->pluck('nama', 'id'))
                            ->searchable()
                            ->required(),
                        DateTimePicker::make('jadwal')
                            ->default(fn (PengajuanKonseling $record) => $record->jadwal_diinginkan)
                            ->required(),
                        Textarea::make('catatan')
                            ->default(fn (PengajuanKonseling $record) => $record->keluhan)
                            ->columnSpanFull(),
                    ])
                    ->action(function (array $data, PengajuanKonseling $record): void {
                        DB::transaction(function () use ($data, $record): void {
                            $siswaId = $data['siswa_id'] ?? null;

                            if (blank($siswaId)) {
                                $siswaId = Siswa::create([
                                    'nama' => $data['siswa_nama'],
                                    'nisn' => $data['siswa_nisn'],
                                    'jenis_kelamin' => $data['siswa_jenis_kelamin'],
                                    'kelas_id' => $data['siswa_kelas_id'],
                                ])->id;
                            }

                            $sesi = SesiKonseling::create([
                                'siswa_id' => $siswaId,
                                'konselor_id' => $data['konselor_id'],
                                'jadwal' => $data['jadwal'],
                                'kategori_masalah' => $record->kategori_masalah,
                                'status' => 'terjadwal',
                                'catatan' => $data['catatan'] ?? $record->keluhan,
                            ]);

                            $record->update([
                                'siswa_id' => $siswaId,
                                'sesi_konseling_id' => $sesi->id,
                                'status' => 'ditindaklanjuti',
                            ]);
                        });
                    }),
                Action::make('tolak')
                    ->label('Tolak')
                    ->icon(Heroicon::OutlinedXCircle)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (PengajuanKonseling $record) => in_array($record->status, ['baru', 'diproses']))
                    ->schema([
                        Textarea::make('catatan_admin')
                            ->label('Alasan Penolakan')
                            ->required(),
                    ])
                    ->action(function (array $data, PengajuanKonseling $record): void {
                        $record->update([
                            'status' => 'ditolak',
                            'catatan_admin' => $data['catatan_admin'],
                        ]);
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
