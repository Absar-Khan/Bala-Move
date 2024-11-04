<?php

namespace App\Console\Commands;

use App\Events\BookingReminderEvent; // Assuming you have an event for sending reminders
use App\Models\Booking;
use App\Helper\BookingStatus;
use Carbon\Carbon;
use Illuminate\Console\Command;

class OneDayBeforeBookingReminder extends Command
{
    protected $signature = 'booking:one-day-reminder';
    protected $description = 'Send reminders for bookings that are one day away';

    public function handle()
    {
        // Get the current date and add one day
        $tomorrow = Carbon::now()->addDay();

        $reminderBookings = Booking::whereIn('status', [
            BookingStatus::NEW->value,
            BookingStatus::SAVED->value,
            BookingStatus::QUOTED->value,
            BookingStatus::ONSITE->value
        ])
            ->whereDate('date', '=', $tomorrow->toDateString())
            ->get();

        if ($reminderBookings->isEmpty()) {
            $this->info('No bookings found that require a reminder.');
            return;
        }

        foreach ($reminderBookings as $booking) {
            event(new BookingReminderEvent($booking));
        }

        $this->info('Reminders have been sent for bookings that are one day away.');
    }
}
