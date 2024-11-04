<?php

namespace App\Listeners;

use App\Events\OneDayReminderEvent;
use App\Mail\OneDayReminder;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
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
        Mail::to($booking->email)->send(new OneDayReminder($booking));
    }
}
