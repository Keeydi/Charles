<?php

namespace App\Filament\Resources\MassSchedules\Pages;

use App\Filament\Resources\MassSchedules\MassScheduleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMassSchedules extends ListRecords
{
    protected static string $resource = MassScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Add New Mass Schedule'),
        ];
    }
}
