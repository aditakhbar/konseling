<?php

namespace App\Filament\Resources\Konselors;

use App\Filament\Resources\Konselors\Pages\CreateKonselor;
use App\Filament\Resources\Konselors\Pages\EditKonselor;
use App\Filament\Resources\Konselors\Pages\ListKonselors;
use App\Filament\Resources\Konselors\Schemas\KonselorForm;
use App\Filament\Resources\Konselors\Tables\KonselorsTable;
use App\Models\Konselor;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;

class KonselorResource extends Resource
{
    protected static ?string $model = Konselor::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|\UnitEnum|null $navigationGroup = 'Data Master';

    protected static ?string $navigationLabel = 'Konselor';

    protected static ?string $modelLabel = 'Konselor';

    protected static ?string $pluralModelLabel = 'Konselor';

    /**
     * Membuat/menghapus data master Konselor dibatasi Admin saja: menghapus
     * Konselor cascade-delete ke semua sesi konseling, pelanggaran, dan
     * surat panggilan miliknya, serta melepas konselor_id akun Guru BK yang
     * tertaut ke record itu. Daftar tetap bisa dilihat semua staf BK.
     *
     * Mengubah (update) dikecualikan: Guru BK boleh mengedit profil
     * Konselor MILIKNYA SENDIRI saja (foto, no. HP, jadwal piket, dst) —
     * konselor lain tetap tidak bisa disentuh. "Miliknya sendiri" dicek
     * lewat lockedKonselorId(), sama seperti field konselor_id yang dikunci
     * di form Sesi Konseling/Pelanggaran/Surat Panggilan.
     *
     * Sengaja override getAuthorizationResponse() (bukan canCreate/canEdit/
     * canDelete/canDeleteAny satu-satu): tombol Edit dan aksi bulk Delete di
     * tabel Filament resolve otorisasinya lewat getEditAuthorizationResponse()/
     * getDeleteAnyAuthorizationResponse(), bukan lewat canEdit()/canDeleteAny().
     * Override canX() saja akan mengamankan route halaman tapi tidak
     * mengamankan tombol tabelnya.
     */
    public static function getAuthorizationResponse(string $action, ?Model $record = null): Response
    {
        if (auth()->user()?->hasRole('Admin') ?? false) {
            return parent::getAuthorizationResponse($action, $record);
        }

        if ($action === 'update') {
            $ownKonselorId = auth()->user()?->lockedKonselorId();

            if ($ownKonselorId !== null && $record instanceof Konselor && $record->id === $ownKonselorId) {
                return parent::getAuthorizationResponse($action, $record);
            }

            return Response::deny();
        }

        if (in_array($action, ['create', 'delete', 'deleteAny'], true)) {
            return Response::deny();
        }

        return parent::getAuthorizationResponse($action, $record);
    }

    public static function form(Schema $schema): Schema
    {
        return KonselorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KonselorsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKonselors::route('/'),
            'create' => CreateKonselor::route('/create'),
            'edit' => EditKonselor::route('/{record}/edit'),
        ];
    }
}
