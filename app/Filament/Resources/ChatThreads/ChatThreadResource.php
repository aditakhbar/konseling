<?php

namespace App\Filament\Resources\ChatThreads;

use App\Filament\Resources\ChatThreads\Pages\EditChatThread;
use App\Filament\Resources\ChatThreads\Pages\ListChatThreads;
use App\Filament\Resources\ChatThreads\RelationManagers\MessagesRelationManager;
use App\Filament\Resources\ChatThreads\Schemas\ChatThreadForm;
use App\Filament\Resources\ChatThreads\Tables\ChatThreadsTable;
use App\Models\ChatThread;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ChatThreadResource extends Resource
{
    protected static ?string $model = ChatThread::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static string|\UnitEnum|null $navigationGroup = 'Layanan Publik';

    protected static ?string $navigationLabel = 'Chat Siswa';

    protected static ?string $modelLabel = 'Chat';

    protected static ?string $pluralModelLabel = 'Chat Siswa';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->withCount('messages');
        $konselorId = auth()->user()?->scopedKonselorId();

        if ($konselorId) {
            $query->where(fn (Builder $q) => $q->where('konselor_id', $konselorId)->orWhereNull('konselor_id'));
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
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return ChatThreadForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ChatThreadsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            MessagesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListChatThreads::route('/'),
            'edit' => EditChatThread::route('/{record}/edit'),
        ];
    }
}
