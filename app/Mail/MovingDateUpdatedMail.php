<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MovingDateUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function build()
    {

        return $this->markdown('emails.moving_date_update')
            ->with([
                'booking' => $this->booking,
            ])
            ->subject('Your Booking Moving Date Has Been Updated');
    }
}
