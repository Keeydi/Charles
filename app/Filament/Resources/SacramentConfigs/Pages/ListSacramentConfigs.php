<?php

namespace App\Filament\Resources\SacramentConfigs\Pages;

use App\Filament\Resources\SacramentConfigs\SacramentConfigResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSacramentConfigs extends ListRecords
{
    protected static string $resource = SacramentConfigResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make()
            //     ->slideOver()
            //     ->modalWidth('7xl')
            //     ->label('Add New Sacrament Configuration'),
        ];
    }
}
