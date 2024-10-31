<?php

namespace App\Dto;

use App\Helper\BookingStatus;

class ReminderDto
{
    public ?string $booking_id;
    public ?string $reminder_date;
    public ?string $reminder_note;

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        $this->reminder_date = isset($request['reminder_date']) ? $request['reminder_date'] : null;
        $this->reminder_note = isset($request['reminder_note']) ? $request['reminder_note'] : null;
        $this->booking_id = isset($request['booking_id']) ? $request['booking_id'] : null;
    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        $this->reminder_date == null ?: $data['date'] = $this->reminder_date;
        $this->reminder_note == null ?: $data['note'] = $this->reminder_note;
        $this->booking_id == null ?: $data['booking_id'] = $this->booking_id;

        return $data;
    }
}
