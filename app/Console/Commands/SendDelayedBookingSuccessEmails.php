<?php

namespace App\Console\Commands;

use App\Events\BookingCompleted;
use App\Helper\BookingStatus;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendDelayedBookingSuccessEmails extends Command
{
    protected $signature = 'check:completed-bookings';
    protected $description = 'Send success emails for bookings completed more than one day ago';

    public function handle()
    {
        $completedBookings = Booking::where('status', BookingStatus::COMPLETED->value)
            ->where('email_sent', false)
            ->where('completed_at', '<', Carbon::now()->subDay())
            ->get();

        if ($completedBookings->isEmpty()) {
            $this->info('No completed bookings found for sending emails.');
            return;
        }

        foreach ($completedBookings as $booking) {
            event(new BookingCompleted($booking));
            $booking->update(['email_sent' => true]);
        }

        $this->info('Delayed booking success emails have been sent successfully.');
    }
}

