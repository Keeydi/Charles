<?php

namespace App\Filament\Resources\Parishioners\Pages;

use App\Filament\Resources\Parishioners\ParishionerResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditParishioner extends EditRecord
{
    protected static string $resource = ParishionerResource::class;

    protected static bool $isModalSlideOver = true;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
