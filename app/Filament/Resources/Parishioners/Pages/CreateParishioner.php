<?php

namespace App\Filament\Resources\Parishioners\Pages;

use App\Filament\Resources\Parishioners\ParishionerResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateParishioner extends CreateRecord
{
    protected static string $resource = ParishionerResource::class;

    protected static bool $isModalSlideOver = true;

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction(),
            $this->getCancelFormAction(),
        ];
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        // Password is already hashed in the form
        // No need to hash it again here

        return $data;
    }
}
