<?php

namespace App\Filament\Resources\SesiKonselings\Pages;

use App\Filament\Concerns\EnforcesOwnKonselorId;
use App\Filament\Resources\SesiKonselings\SesiKonselingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSesiKonseling extends EditRecord
{
    use EnforcesOwnKonselorId;

    protected static string $resource = SesiKonselingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return $this->overrideKonselorIdWithOwnIfLocked($data);
    }
}
