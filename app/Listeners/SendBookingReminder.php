<?php

namespace App\Listeners;

use App\Events\BookingReminderEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingReminder;


class SendBookingReminder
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
    public function handle(BookingReminderEvent $event)
    {
        $booking = $event->booking;

        if (!$booking->email_sent) {


            Mail::to($booking->email)->send(new BookingReminder($booking));

            $booking->update(['email_sent' => true]);
        } else {
            Log::info('Email already sent for this booking', ['booking_id' => $booking->id]);
        }
    }
}
