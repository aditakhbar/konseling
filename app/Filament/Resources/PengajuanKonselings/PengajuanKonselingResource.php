<?php

namespace App\Filament\Resources\PengajuanKonselings;

use App\Filament\Resources\PengajuanKonselings\Pages\ListPengajuanKonselings;
use App\Filament\Resources\PengajuanKonselings\Pages\ViewPengajuanKonseling;
use App\Filament\Resources\PengajuanKonselings\Schemas\PengajuanKonselingForm;
use App\Filament\Resources\PengajuanKonselings\Schemas\PengajuanKonselingInfolist;
use App\Filament\Resources\PengajuanKonselings\Tables\PengajuanKonselingsTable;
use App\Models\PengajuanKonseling;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PengajuanKonselingResource extends Resource
{
    protected static ?string $model = PengajuanKonseling::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInbox;

    protected static string|\UnitEnum|null $navigationGroup = 'Layanan Publik';

    protected static ?string $navigationLabel = 'Pengajuan Konseling';

    protected static ?string $modelLabel = 'Pengajuan Konseling';

    protected static ?string $pluralModelLabel = 'Pengajuan Konseling';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $konselorId = auth()->user()?->scopedKonselorId();

        if ($konselorId !== null) {
            // Belum ditindaklanjuti (belum ada sesi/konselor) tetap terlihat sebagai
            // antrean bersama; setelah ditindaklanjuti hanya konselor yang bersangkutan.
            $query->where(fn (Builder $q) => $q->whereNull('sesi_konseling_id')
                ->orWhereHas('sesiKonseling', fn (Builder $sq) => $sq->where('konselor_id', $konselorId)));
        }

        return $query;
    }

    public static function getNavigationBadge(): ?string
    {
        $count = static::getEloquentQuery()->where('status', 'baru')->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function canCreate(): bool
    {
        // Pengajuan hanya boleh dibuat oleh siswa lewat form publik, bukan diinput manual oleh staf.
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        // Data keluhan adalah milik siswa; status hanya boleh berubah lewat action
        // "Tindak Lanjuti" / "Tolak" agar konsisten dengan sesi konseling & catatan admin.
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return PengajuanKonselingForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PengajuanKonselingInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PengajuanKonselingsTable::configure($table);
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
            'index' => ListPengajuanKonselings::route('/'),
            'view' => ViewPengajuanKonseling::route('/{record}'),
        ];
    }
}
