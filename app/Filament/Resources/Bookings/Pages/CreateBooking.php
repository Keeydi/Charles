<?php

namespace App\Filament\Resources\Bookings\Pages;

use App\Filament\Resources\Bookings\BookingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBooking extends CreateRecord
{
    protected static string $resource = BookingResource::class;

    // Use full page instead of modal slide-over for better form visibility
    protected static bool $isModalSlideOver = false;

    /**
     * Get the page title
     */
    public function getTitle(): string
    {
        return 'Create Sacrament Booking';
    }

    /**
     * Get the heading
     */
    public function getHeading(): string
    {
        return 'Create New Sacrament Booking';
    }

    /**
     * Get the subheading
     */
    public function getSubHeading(): ?string
    {
        return 'Complete all required information to create a new sacrament booking';
    }
}
