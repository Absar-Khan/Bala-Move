<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\WhatsappMessage; // Example of a message class for WhatsApp notifications

class ShareBookingWhatsApp extends Notification
{
    protected $booking;

    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    public function via($notifiable)
    {
        return ['whatsapp'];
    }

    public function toWhatsapp($notifiable)
    {
        return (new WhatsappMessage)
            ->content('Your booking details...')
            ->to($this->booking->customer_phone);
    }
}
