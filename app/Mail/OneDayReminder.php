<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OneDayReminder extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function build()
    {
        return $this->view('emails.one_day_reminder')
            ->with([
                'customerName' => $this->booking->name,
                'bookingDate' => now()->format('F j, Y'),
                'companyName' => config('app.name'),
            ]);
    }
}
