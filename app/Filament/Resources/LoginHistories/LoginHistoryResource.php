<?php

namespace App\Filament\Resources\LoginHistories;

use App\Filament\Resources\LoginHistories\Pages\ListLoginHistories;
use App\Filament\Resources\LoginHistories\Tables\LoginHistoriesTable;
use App\Models\LoginHistory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;

class LoginHistoryResource extends Resource
{
    protected static ?string $model = LoginHistory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static string|\UnitEnum|null $navigationGroup = 'Keamanan';

    protected static ?string $navigationLabel = 'Riwayat Login';

    protected static ?string $modelLabel = 'Riwayat Login';

    protected static ?string $pluralModelLabel = 'Riwayat Login';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        $count = static::getEloquentQuery()
            ->where('status', 'failed')
            ->where('created_at', '>=', now()->subDay())
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    /**
     * Riwayat login adalah jejak audit keamanan (termasuk percobaan login
     * gagal) — dibatasi Admin saja baik untuk melihat maupun menghapus.
     * Guru BK tidak perlu dan tidak berhak mengaksesnya. Create/update selalu
     * ditolak siapa pun karena riwayat login hanya tercatat otomatis lewat
     * event login, bukan input manual.
     *
     * Override getAuthorizationResponse() (bukan canX() satu-satu) supaya
     * tombol tabel ikut konsisten kalau suatu saat ditambahkan — sama
     * seperti alasan App\Filament\Concerns\RestrictsMutationsToAdmin, tapi
     * resource ini juga mengunci 'viewAny' dan menolak create/update untuk
     * SEMUA orang (termasuk Admin), jadi tidak bisa pakai trait itu apa
     * adanya.
     */
    public static function getAuthorizationResponse(string $action, ?Model $record = null): Response
    {
        return match ($action) {
            'create', 'update' => Response::deny(),
            'viewAny', 'delete', 'deleteAny' => (auth()->user()?->hasRole('Admin') ?? false)
                ? Response::allow()
                : Response::deny(),
            default => parent::getAuthorizationResponse($action, $record),
        };
    }

    public static function table(Table $table): Table
    {
        return LoginHistoriesTable::configure($table);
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
            'index' => ListLoginHistories::route('/'),
        ];
    }
}
