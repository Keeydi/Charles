<?php

namespace App\Filament\Resources\Bookings\Pages;

use App\Filament\Resources\Bookings\BookingResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditBooking extends EditRecord
{
    protected static string $resource = BookingResource::class;

    // Use full page instead of modal slide-over for better form visibility
    protected static bool $isModalSlideOver = false;

    /**
     * Get the page title
     */
    public function getTitle(): string
    {
        return 'Edit Sacrament Booking';
    }

    /**
     * Get the heading
     */
    public function getHeading(): string
    {
        return 'Edit Sacrament Booking';
    }

    /**
     * Get the subheading
     */
    public function getSubHeading(): ?string
    {
        return 'Update the booking information below';
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
