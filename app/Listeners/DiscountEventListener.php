<?php

namespace App\Listeners;

use App\Events\DiscountEvent;
use App\Mail\DiscountUpdatedMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class DiscountEventListener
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
    public function handle(DiscountEvent $event)
    {
        $booking = $event->booking;

        Mail::to($booking->email)->send(new DiscountUpdatedMail($booking));
        $booking->update(['email_sent' => true]);
    }
}
