<?php

namespace App\Filament\Resources\SacramentConfigs\Pages;

use App\Filament\Resources\SacramentConfigs\SacramentConfigResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSacramentConfig extends ViewRecord
{
    protected static string $resource = SacramentConfigResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // EditAction::make(),
        ];
    }
}
