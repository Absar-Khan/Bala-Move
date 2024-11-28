<?php

namespace App\Listeners;

use App\Events\ShareBilty;
use App\Mail\BiltyEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendBiltyEmail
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
    public function handle(ShareBilty $event)
    {
        $bilty = $event->bilty;
        $recipientEmail = $bilty->booking->email;
        Mail::to($recipientEmail)->send(new BiltyEmail($bilty));
    }
}
