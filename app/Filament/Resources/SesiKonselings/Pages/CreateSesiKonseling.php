<?php

namespace App\Filament\Resources\SesiKonselings\Pages;

use App\Filament\Concerns\EnforcesOwnKonselorId;
use App\Filament\Resources\SesiKonselings\SesiKonselingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSesiKonseling extends CreateRecord
{
    use EnforcesOwnKonselorId;

    protected static string $resource = SesiKonselingResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->overrideKonselorIdWithOwnIfLocked($data);
    }
}
