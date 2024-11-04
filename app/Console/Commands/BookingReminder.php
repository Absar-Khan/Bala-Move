<?php

namespace App\Console\Commands;

use App\Events\BookingReminderEvent;
use App\Helper\BookingStatus;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Console\Command;

class BookingReminder extends Command
{
    protected $signature = 'booking:reminder';
    protected $description = 'Send reminders for bookings based on status and age';
    protected $defaultReminderInDays = 14;
    protected $defaultLostInDays = 60;

    public function handle()
    {
        $twoWeeksCutoffDate = Carbon::now()->subDays($this->defaultReminderInDays);
        $sixtyDaysCutoffDate = Carbon::now()->subDays($this->defaultLostInDays);

        $recentBookings = Booking::whereIn('status', [
            BookingStatus::ONSITE->value,
            BookingStatus::QUOTED->value,
            BookingStatus::NEW->value,
            BookingStatus::SAVED->value
        ])
            ->where('created_at', '>=', $twoWeeksCutoffDate)
            ->get();

        if ($recentBookings->isNotEmpty()) {
            foreach ($recentBookings as $booking) {
                event(new BookingReminderEvent($booking));
            }
            $this->info('User messages have been sent for recent bookings.');
        } else {
            $this->info('No recent bookings found for reminder to user.');
        }

        $oldBookings = Booking::whereIn('status', [
            BookingStatus::ONSITE->value,
            BookingStatus::QUOTED->value,
            BookingStatus::NEW->value,
            BookingStatus::SAVED->value
        ])
            ->where('created_at', '<', $sixtyDaysCutoffDate)
            ->get();

        if ($oldBookings->isEmpty()) {
            $this->info('No old bookings found for updating status to lost.');
        } else {
            foreach ($oldBookings as $booking) {
                $booking->update(['status' => BookingStatus::LOST->value]);
            }
            $this->info('Old bookings have been marked as "lost".');
        }
    }
}
