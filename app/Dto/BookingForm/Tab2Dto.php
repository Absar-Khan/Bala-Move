<?php

namespace App\Dto\BookingForm;

class Tab2Dto
{
    public readonly string $booking_id;
    public readonly ?string $moving_date;
    public readonly ?string $time;
    public readonly bool $flexible_date;
    public readonly bool $one_day_advance;
    public readonly bool $shift_in_2_days;

    public function __construct($request)
    {
        $this->booking_id = $request['booking_id'];
        $this->moving_date = $request['moving_date'];
        $this->time = $request['time'];
        $this->flexible_date = isset($request['flexible_date']) && $request['flexible_date'] === '1';
        $this->one_day_advance = isset($request['one_day_advance']) && $request['one_day_advance'] === '1';
        $this->shift_in_2_days = isset($request['shift_in_2_days']) && $request['shift_in_2_days'] === '1';
    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        return [
            'booking_id' => $this->booking_id,
            'moving_date' => $this->moving_date,
            'time' => $this->time,
            'flexible_date' => $this->flexible_date,
            'one_day_advance' => $this->one_day_advance,
            'shift_in_2_days' => $this->shift_in_2_days,
        ];
    }
}
