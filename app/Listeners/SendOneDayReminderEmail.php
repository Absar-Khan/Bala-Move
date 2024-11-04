<?php

namespace App\Listeners;

use App\Events\OneDayReminderEvent;
use App\Mail\OneDayReminder;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendOneDayReminderEmail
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
    public function handle(OneDayReminderEvent $event)
    {

        $booking = $event->booking;
        Log::info('Handling One Day reminder', ['booking' => $booking]);
        if (!$booking->email_sent) {
            Mail::to($booking->email)->send(new OneDayReminder($booking));
            $booking->update(['email_sent' => true]);
        } else {
            Log::info('Email already sent for this booking', ['booking_id' => $booking->id]);
        }
    }
}
