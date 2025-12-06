<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingCancelledNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected Booking $booking,
        protected string $recipientType = 'parishioner', // parishioner|admin
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $booking = $this->booking;

        $mail = (new MailMessage)
            ->subject('Booking has been cancelled')
            ->line('A booking for '.$booking->sacrament_display_name.' has been cancelled.')
            ->line('Date: '.$booking->requested_date?->format('M d, Y'))
            ->line('Time: '.($booking->time_slot ? date('g:i A', strtotime($booking->time_slot)) : 'N/A'))
            ->line('Parishioner: '.$booking->parishioner?->full_name);

        if ($this->recipientType === 'parishioner') {
            $mail->greeting('Hello '.$booking->parishioner?->first_name ?? 'Parishioner')
                ->line('Your booking has been cancelled.')
                ->lineIf(
                    filled($booking->cancellation_reason),
                    'Reason: '.$booking->cancellation_reason
                )
                ->action('View your bookings', route('dashboard'));
        } else {
            $mail->greeting('Hello Father / Admin')
                ->line('This is a notice that a booking has been cancelled.')
                ->action('Open admin panel', route('filament.admin.pages.dashboard'));
        }

        return $mail;
    }
}







