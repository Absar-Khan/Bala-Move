<?php

namespace App\Console\Commands;

use App\Events\BookingCancelledEvent;
use App\Models\Booking;
use App\Helper\BookingStatus;
use Illuminate\Console\Command;

class SendBookingCancellationEmails extends Command
{
    // protected $signature = 'booking:send-cancellation-emails';
    // protected $description = 'Send cancellation emails for cancelled bookings';

    // public function handle()
    // {
    //     $cancelledBookings = Booking::where('status', BookingStatus::CANCELLED->value)->get();

    //     if ($cancelledBookings->isEmpty()) {
    //         $this->info('No cancelled bookings found for sending cancellation emails.');
    //         return;
    //     }

    //     foreach ($cancelledBookings as $booking) {
    //         event(new BookingCancelledEvent($booking));
    //     }

    //     $this->info('Cancellation emails have been sent for cancelled bookings.');
    // }
}
