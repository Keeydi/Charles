<?php

namespace App\Filament\Resources\Parishioners\Pages;

use App\Filament\Resources\Parishioners\ParishionerResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewParishioner extends ViewRecord
{
    protected static string $resource = ParishionerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
