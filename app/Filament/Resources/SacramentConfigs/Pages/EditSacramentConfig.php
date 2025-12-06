<?php

namespace App\Filament\Resources\SacramentConfigs\Pages;

use App\Filament\Resources\SacramentConfigs\SacramentConfigResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSacramentConfig extends EditRecord
{
    protected static string $resource = SacramentConfigResource::class;

    protected static bool $isModalSlideOver = true;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
