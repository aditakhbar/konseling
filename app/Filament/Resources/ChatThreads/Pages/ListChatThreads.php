<?php

namespace App\Filament\Resources\ChatThreads\Pages;

use App\Filament\Resources\ChatThreads\ChatThreadResource;
use Filament\Resources\Pages\ListRecords;

class ListChatThreads extends ListRecords
{
    protected static string $resource = ChatThreadResource::class;
}
