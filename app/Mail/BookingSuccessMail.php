<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookingSuccessMail extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function build()
    {
        $reviewUrl = route('reviews.create', ['company_id' => $this->booking->company_id]);

        return $this->markdown('auth.emails.booking_success')
            ->with([
                'booking' => $this->booking,
                'reviewUrl' => $reviewUrl,
            ])
            ->subject('Thank You for Your Booking!');
    }
}
