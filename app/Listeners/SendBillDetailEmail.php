<?php

namespace App\Listeners;

use App\Events\ShareBillDetail;
use App\Mail\ShareBillDetailEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendBillDetailEmail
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
    public function handle(ShareBillDetail $event): void
    {
        $booking = $event->booking;
        $type = $event->type;
        $id = $event->id;

        Mail::to($booking?->email)
            ->send(new ShareBillDetailEmail($booking,$type,$id));
    }
}
