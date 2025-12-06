<?php

namespace App\Filament\Resources\MassSchedules\Pages;

use App\Filament\Resources\MassSchedules\MassScheduleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMassSchedule extends CreateRecord
{
    protected static string $resource = MassScheduleResource::class;

    protected static bool $isModalSlideOver = true;
}
