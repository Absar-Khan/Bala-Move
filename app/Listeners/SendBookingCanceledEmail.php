<?php

namespace App\Listeners;

use App\Events\BookingCanceledEvent;
use App\Events\BookingConfirmedEvent;
use App\Mail\BookingCanceledMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendBookingCanceledEmail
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
    public function handle(BookingCanceledEvent $event)
    {
        $booking = $event->booking;

        // if (!$booking->email_sent) {
            Mail::to($booking->email)->send(new BookingCanceledMail($booking));
            $booking->update(['email_sent' => true]);
        // }
    }
}
