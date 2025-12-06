<?php

namespace App\Filament\Resources\Parishioners\Pages;

use App\Filament\Resources\Parishioners\ParishionerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListParishioners extends ListRecords
{
    protected static string $resource = ParishionerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Register New Parishioner'),
        ];
    }
}
