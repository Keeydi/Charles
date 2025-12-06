<?php

namespace App\Filament\Resources\Bookings\Pages;

use App\Filament\Resources\Bookings\BookingResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBooking extends ViewRecord
{
    protected static string $resource = BookingResource::class;

    /**
     * Get the page title
     */
    public function getTitle(): string
    {
        return 'View Sacrament Booking';
    }

    /**
     * Get the heading
     */
    public function getHeading(): string
    {
        return 'View Sacrament Booking';
    }

    /**
     * Get the subheading
     */
    public function getSubHeading(): ?string
    {
        return 'Complete booking information and details';
    }

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
