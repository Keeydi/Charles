<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected Booking $booking,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $booking = $this->booking;

        return (new MailMessage)
            ->subject('Your booking request has been received')
            ->greeting('Hello '.$booking->parishioner?->first_name ?? 'Parishioner')
            ->line('We have received your booking request for '.$booking->sacrament_display_name.'.')
            ->line('Requested date: '.$booking->requested_date?->format('M d, Y'))
            ->line('Time: '.($booking->time_slot ? date('g:i A', strtotime($booking->time_slot)) : 'To be scheduled'))
            ->line('Current status: '.$booking->status)
            ->action('View your bookings', route('dashboard'))
            ->line('We will notify you once your booking has been reviewed.');
    }
}







