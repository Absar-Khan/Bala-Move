<?php

namespace App\Listeners;

use App\Mail\ShareCustomerDetailsMail;
use App\Events\ShareWithCustomer;
use App\Events\ShareWithTeam;
use App\Mail\ShareTeamDetailsMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendTeamEmail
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

    public function handle(ShareWithTeam $event)
    {
        $booking = $event->booking;
        // dd($booking);
        Mail::to($booking->email)->send(new ShareTeamDetailsMail($booking));
    }
}
