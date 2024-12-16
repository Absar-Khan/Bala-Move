<?php

namespace App\Listeners;

use App\Events\SubmitQuotedForm;
use App\Mail\QuotedFormEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendQuotedFormEmail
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
    public function handle(SubmitQuotedForm $event)
    {

        $data = $event?->data;

        $recipientEmail = $data?->email;
        Mail::to($recipientEmail)->send(new QuotedFormEmail($data));
    }
}
