<?php

namespace App\Filament\Resources\PengajuanKonselings\Pages;

use App\Filament\Resources\PengajuanKonselings\PengajuanKonselingActions;
use App\Filament\Resources\PengajuanKonselings\PengajuanKonselingResource;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewPengajuanKonseling extends ViewRecord
{
    protected static string $resource = PengajuanKonselingResource::class;

    public function getTitle(): string
    {
        return "Pengajuan Konseling — {$this->getRecord()->nama}";
    }

    public function getBreadcrumb(): string
    {
        return 'Detail';
    }

    protected function getHeaderActions(): array
    {
        return [
            PengajuanKonselingActions::tindakLanjuti(),
            PengajuanKonselingActions::tolak(),
            ActionGroup::make([
                DeleteAction::make(),
            ])
                ->label('Lainnya')
                ->icon(Heroicon::OutlinedEllipsisVertical)
                ->color('gray'),
        ];
    }
}
