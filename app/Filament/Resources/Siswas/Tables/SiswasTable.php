<?php

namespace App\Filament\Resources\Siswas\Tables;

use App\Models\Siswa;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class SiswasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nisn')
                    ->label('NISN')
                    ->searchable(),
                TextColumn::make('jenis_kelamin')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'L' ? 'Laki-laki' : 'Perempuan')
                    ->color(fn (string $state): string => $state === 'L' ? 'info' : 'warning'),
                TextColumn::make('kelas.nama_kelas')
                    ->label('Kelas')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nama_ortu')
                    ->label('Orang Tua/Wali')
                    ->toggleable(),
                TextColumn::make('total_poin_pelanggaran')
                    ->label('Poin Pelanggaran')
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state >= 50 => 'danger',
                        $state >= 25 => 'warning',
                        default => 'success',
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
                //
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('resetPassword')
                    ->label('Reset Password')
                    ->icon(Heroicon::OutlinedKey)
                    ->color('warning')
                    // Biodata siswa dibatasi Admin saja (lihat doc-comment
                    // SiswaResource::getAuthorizationResponse()), tapi Reset
                    // Password sengaja dikecualikan: Guru BK sering perlu
                    // bantu siswa yang lupa password tanpa harus lapor Admin
                    // dulu. Tetap aman karena action ini cuma bisa dipakai
                    // lewat baris tabel, dan tabelnya sendiri sudah dibatasi
                    // getEloquentQuery() ke siswa yang pernah ditangani
                    // Guru BK bersangkutan (bukan seluruh siswa sekolah).
                    ->visible(fn (): bool => auth()->user()?->hasAnyRole(['Admin', 'Guru BK']) ?? false)
                    ->requiresConfirmation()
                    ->modalHeading('Reset Password Siswa')
                    ->modalDescription(fn (Siswa $record): string => "Password {$record->nama} akan direset ke NISN ({$record->nisn}). Siswa akan diminta membuat password baru saat login berikutnya.")
                    ->modalSubmitActionLabel('Reset Password')
                    ->action(function (Siswa $record): void {
                        // remember_token ikut dirotasi: tanpa ini, cookie
                        // "remember me" siswa yang masih tersimpan di
                        // perangkat lain tetap bisa dipakai auto-login
                        // sebagai siswa ini walau passwordnya baru saja
                        // direset — lalu memanfaatkan must_change_password
                        // untuk mengambil alih akun tanpa tahu password lama.
                        $record->update([
                            'password' => $record->nisn,
                            'must_change_password' => true,
                            'remember_token' => Str::random(60),
                        ]);

                        Notification::make()
                            ->title('Password berhasil direset')
                            ->body("Password {$record->nama} sudah dikembalikan ke NISN ({$record->nisn}).")
                            ->success()
                            ->send();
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
