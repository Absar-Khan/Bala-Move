<?php

namespace App\Listeners;

use App\Events\BookingCompleted;
use App\Mail\BookingSuccessMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendBookingSuccessEmail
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
    public function handle(BookingCompleted $event)
    {
        $booking = $event->booking;
        Log::info('Handling booking completed event', ['booking' => $booking]);
        if (!$booking->email_sent) {
            Mail::to($booking->email)->send(new BookingSuccessMail($booking));

            $booking->update(['email_sent' => true]);
        } else {
            Log::info('Email already sent for this booking', ['booking_id' => $booking->id]);
        }
    }
}
