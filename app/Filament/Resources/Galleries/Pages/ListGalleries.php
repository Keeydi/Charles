<?php

namespace App\Filament\Resources\Galleries\Pages;

use App\Filament\Resources\Galleries\GalleryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGalleries extends ListRecords
{
    protected static string $resource = GalleryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Upload Single Photo'),
            Actions\Action::make('batchUpload')
                ->label('Batch Upload (Album)')
                ->icon('heroicon-o-photo')
                ->url(fn () => GalleryResource::getUrl('batch-upload')),
        ];
    }
}
