<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingAcceptedNotification extends Notification implements ShouldQueue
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
            ->subject('Your booking has been accepted')
            ->greeting('Hello '.$booking->parishioner?->first_name ?? 'Parishioner')
            ->line('Your booking for '.$booking->sacrament_display_name.' has been accepted.')
            ->line('Date: '.$booking->requested_date?->format('M d, Y'))
            ->line('Time: '.($booking->time_slot ? date('g:i A', strtotime($booking->time_slot)) : 'To be confirmed'))
            ->line('Status: '.$booking->status)
            ->action('View booking details', route('dashboard'))
            ->line('Please follow any instructions given by the parish to complete your preparation and payment.');
    }
}







