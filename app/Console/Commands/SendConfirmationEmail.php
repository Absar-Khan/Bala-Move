<?php

namespace App\Console\Commands;

use App\Events\BookingConfirmedEvent;
use App\Models\Booking;
use App\Helper\BookingStatus;
use Illuminate\Console\Command;

class SendConfirmationEmail extends Command
{
    protected $signature = 'booking:send-confirmation-emails';
    protected $description = 'Send confirmation emails for bookings that have been confirmed';

    public function handle()
    {
        $confirmedBookings =
            Booking::where('status', BookingStatus::CONFIRM->value)->get();

        if ($confirmedBookings->isEmpty()) {
            $this->info('No confirmed bookings found for sending confirmation emails.');
            return;
        }
        foreach ($confirmedBookings as $booking) {
            event(new BookingConfirmedEvent($booking));
        }


        $this->info('Confirmation emails have been sent for confirmed bookings.');
    }
}
