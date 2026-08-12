<?php

namespace App\Filament\Resources\SuratPanggilans;

use App\Filament\Resources\SuratPanggilans\Pages\CreateSuratPanggilan;
use App\Filament\Resources\SuratPanggilans\Pages\EditSuratPanggilan;
use App\Filament\Resources\SuratPanggilans\Pages\ListSuratPanggilans;
use App\Filament\Resources\SuratPanggilans\Schemas\SuratPanggilanForm;
use App\Filament\Resources\SuratPanggilans\Tables\SuratPanggilansTable;
use App\Models\SuratPanggilan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SuratPanggilanResource extends Resource
{
    protected static ?string $model = SuratPanggilan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static string|\UnitEnum|null $navigationGroup = 'Konseling';

    protected static ?string $navigationLabel = 'Surat Panggilan';

    protected static ?string $modelLabel = 'Surat Panggilan';

    protected static ?string $pluralModelLabel = 'Surat Panggilan';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $konselorId = auth()->user()?->scopedKonselorId();

        if ($konselorId !== null) {
            $query->where('konselor_id', $konselorId);
        }

        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return SuratPanggilanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SuratPanggilansTable::configure($table);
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
            'index' => ListSuratPanggilans::route('/'),
            'create' => CreateSuratPanggilan::route('/create'),
            'edit' => EditSuratPanggilan::route('/{record}/edit'),
        ];
    }
}
