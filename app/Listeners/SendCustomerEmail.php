<?php

namespace App\Listeners;

use App\Mail\ShareCustomerDetailsMail;
use App\Events\ShareWithCustomer;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendCustomerEmail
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

    public function handle(ShareWithCustomer $event)
    {
        $booking = $event->booking;
        Mail::to($booking->email)->send(new ShareCustomerDetailsMail($booking));
    }
}
