<?php

namespace App\Listeners;

use App\Events\MovingDateUpdated;
use App\Mail\MovingDateUpdatedMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendMovingDateUpdatedEmail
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
    public function handle(MovingDateUpdated $event)
    {
        $booking = $event->booking;


            Mail::to($booking->email)->send(new MovingDateUpdatedMail($booking));
            $booking->update(['email_sent' => true]);

    }

}
