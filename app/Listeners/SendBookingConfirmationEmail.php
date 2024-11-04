<?php

namespace App\Listeners;

use App\Events\BookingConfirmedEvent;
use App\Mail\BookingConfirmation;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendBookingConfirmationEmail
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(BookingConfirmedEvent $event)
    {
        $booking = $event->booking;

        if (!$booking->email_sent) {
            Mail::to($booking->email)->send(new BookingConfirmation($booking));
            $booking->update(['email_sent' => true]);
        }
    }
}
