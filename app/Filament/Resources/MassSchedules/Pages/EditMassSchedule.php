<?php

namespace App\Filament\Resources\MassSchedules\Pages;

use App\Filament\Resources\MassSchedules\MassScheduleResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditMassSchedule extends EditRecord
{
    protected static string $resource = MassScheduleResource::class;

    protected static bool $isModalSlideOver = true;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
