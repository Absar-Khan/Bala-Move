<?php

namespace App\Dto;

class ReminderDto
{
    public ?string $booking_id;
    public ?string $reminder_date;
    public ?string $action;
    public ?string $reminder_note;
    public ?string $time;

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        $this->booking_id = isset($request['booking_id']) ? $request['booking_id'] : null;
        $this->reminder_date = isset($request['reminder_date']) ? $request['reminder_date'] : null;
        $this->action = isset($request['action']) ? $request['action'] : null;
        $this->reminder_note = isset($request['reminder_note']) ? $request['reminder_note'] : null;
        $this->time = isset($request['time']) ? $request['time'] : null;
    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        $data=[];
        $this->booking_id == null ?: $data['booking_id'] = $this->booking_id;
        $this->reminder_date == null ?: $data['date'] = $this->reminder_date;
        $this->action == null ?: $data['status'] = $this->action;
        $this->reminder_note == null ?: $data['note'] = $this->reminder_note;
        $this->time == null ?: $data['time'] = $this->time;
        return $data;
    }
}
