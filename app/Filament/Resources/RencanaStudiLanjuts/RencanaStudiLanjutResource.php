<?php

namespace App\Filament\Resources\RencanaStudiLanjuts;

use App\Filament\Resources\RencanaStudiLanjuts\Pages\CreateRencanaStudiLanjut;
use App\Filament\Resources\RencanaStudiLanjuts\Pages\EditRencanaStudiLanjut;
use App\Filament\Resources\RencanaStudiLanjuts\Pages\ListRencanaStudiLanjuts;
use App\Filament\Resources\RencanaStudiLanjuts\Schemas\RencanaStudiLanjutForm;
use App\Filament\Resources\RencanaStudiLanjuts\Tables\RencanaStudiLanjutsTable;
use App\Models\RencanaStudiLanjut;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RencanaStudiLanjutResource extends Resource
{
    protected static ?string $model = RencanaStudiLanjut::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFlag;

    protected static string|\UnitEnum|null $navigationGroup = 'Karir & Prestasi';

    protected static ?string $navigationLabel = 'Rencana Studi Lanjut';

    protected static ?string $modelLabel = 'Rencana Studi Lanjut';

    protected static ?string $pluralModelLabel = 'Rencana Studi Lanjut';

    public static function form(Schema $schema): Schema
    {
        return RencanaStudiLanjutForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RencanaStudiLanjutsTable::configure($table);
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
            'index' => ListRencanaStudiLanjuts::route('/'),
            'create' => CreateRencanaStudiLanjut::route('/create'),
            'edit' => EditRencanaStudiLanjut::route('/{record}/edit'),
        ];
    }
}
