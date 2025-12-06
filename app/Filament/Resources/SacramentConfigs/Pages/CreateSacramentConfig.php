<?php

namespace App\Filament\Resources\SacramentConfigs\Pages;

use App\Filament\Resources\SacramentConfigs\SacramentConfigResource;
use App\Models\SacramentConfig;
use Filament\Resources\Pages\CreateRecord;

class CreateSacramentConfig extends CreateRecord
{
    protected static string $resource = SacramentConfigResource::class;

    protected static bool $isModalSlideOver = true;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    public function beforeCreate(): void
    {
        // Check if sacrament type already exists (case-insensitive)
        if (SacramentConfig::where('sacrament_type', strtolower($this->data['sacrament_type']))->exists()) {
            $this->addError('data.sacrament_type', 'This sacrament type is already configured. Sacrament types must be unique.');

            return;
        }

        // Convert to lowercase for consistency
        $this->data['sacrament_type'] = strtolower($this->data['sacrament_type']);
    }
}
