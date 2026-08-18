<?php

namespace App\Filament\Resources\Siswas;

use App\Filament\Concerns\RestrictsMutationsToAdmin;
use App\Filament\Resources\Siswas\Pages\CreateSiswa;
use App\Filament\Resources\Siswas\Pages\EditSiswa;
use App\Filament\Resources\Siswas\Pages\ListSiswas;
use App\Filament\Resources\Siswas\Pages\ViewSiswa;
use App\Filament\Resources\Siswas\RelationManagers\PelanggaransRelationManager;
use App\Filament\Resources\Siswas\RelationManagers\SesiKonselingsRelationManager;
use App\Filament\Resources\Siswas\Schemas\SiswaForm;
use App\Filament\Resources\Siswas\Tables\SiswasTable;
use App\Models\Siswa;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SiswaResource extends Resource
{
    use RestrictsMutationsToAdmin;

    protected static ?string $model = Siswa::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static string|\UnitEnum|null $navigationGroup = 'Data Master';

    protected static ?string $navigationLabel = 'Siswa';

    protected static ?string $modelLabel = 'Siswa';

    protected static ?string $pluralModelLabel = 'Siswa';

    // Membuat/mengubah/menghapus data master Siswa dibatasi Admin saja agar
    // biodata (NISN, kelas, dst) tetap satu sumber kebenaran. Guru BK cukup
    // membaca (dibatasi lagi ke siswa yang pernah ditanganinya, lihat
    // getEloquentQuery di bawah) untuk keperluan konseling sehari-hari —
    // lihat RestrictsMutationsToAdmin.
    //
    // Pengecualian: aksi "Reset Password" di SiswasTable boleh dipakai Guru
    // BK juga (bukan cuma Admin) — lihat komentar di sana.

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $konselorId = auth()->user()?->scopedKonselorId();

        if ($konselorId !== null) {
            // Guru BK hanya melihat siswa yang pernah punya sesi konseling,
            // pelanggaran, atau chat dengan dirinya sendiri.
            $query->where(fn (Builder $q) => $q
                ->whereHas('sesiKonselings', fn (Builder $sq) => $sq->where('konselor_id', $konselorId))
                ->orWhereHas('pelanggarans', fn (Builder $sq) => $sq->where('konselor_id', $konselorId))
                ->orWhereHas('chatThreads', fn (Builder $sq) => $sq->where('konselor_id', $konselorId)));
        }

        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return SiswaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SiswasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            SesiKonselingsRelationManager::class,
            PelanggaransRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSiswas::route('/'),
            'create' => CreateSiswa::route('/create'),
            // Halaman View (read-only) dibutuhkan supaya Guru BK tetap bisa
            // membuka profil siswa dan relation manager Riwayat Konseling/
            // Pelanggaran di bawahnya walau tidak boleh mengedit biodata —
            // canEdit() dibatasi Admin, jadi tanpa ini mereka 403 total.
            'view' => ViewSiswa::route('/{record}'),
            'edit' => EditSiswa::route('/{record}/edit'),
        ];
    }
}
