<?php

namespace App\Filament\Resources\PengajuanKonselings;

use App\Filament\Resources\PengajuanKonselings\Pages\CreatePengajuanKonseling;
use App\Filament\Resources\PengajuanKonselings\Pages\EditPengajuanKonseling;
use App\Filament\Resources\PengajuanKonselings\Pages\ListPengajuanKonselings;
use App\Filament\Resources\PengajuanKonselings\Schemas\PengajuanKonselingForm;
use App\Filament\Resources\PengajuanKonselings\Tables\PengajuanKonselingsTable;
use App\Models\PengajuanKonseling;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PengajuanKonselingResource extends Resource
{
    protected static ?string $model = PengajuanKonseling::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInbox;

    protected static string|\UnitEnum|null $navigationGroup = 'Layanan Publik';

    protected static ?string $navigationLabel = 'Pengajuan Konseling';

    protected static ?string $modelLabel = 'Pengajuan Konseling';

    protected static ?string $pluralModelLabel = 'Pengajuan Konseling';

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('status', 'baru')->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Schema $schema): Schema
    {
        return PengajuanKonselingForm::configure($schema);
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
            'create' => CreatePengajuanKonseling::route('/create'),
            'edit' => EditPengajuanKonseling::route('/{record}/edit'),
        ];
    }
}
