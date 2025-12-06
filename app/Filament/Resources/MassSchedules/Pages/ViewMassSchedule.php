<?php

namespace App\Filament\Resources\MassSchedules\Pages;

use App\Filament\Resources\MassSchedules\MassScheduleResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewMassSchedule extends ViewRecord
{
    protected static string $resource = MassScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
