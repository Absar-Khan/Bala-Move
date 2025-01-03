<?php

namespace App\Dto\BookingForm;

class Tab2Dto
{
    public $booking_id;
    public $moving_date;
    public $multiple_moving_dates;
    public $visit_date;
    public $time;
    public $flexible_date;
    public $one_day_advance;
    public $shift_in_2_days;

    public function __construct($request)
    {
        // dd($request->all());
        $this->booking_id = isset($request['booking_id']) ? $request['booking_id'] : null;
        $this->moving_date = isset($request['moving_date']) ? $request['moving_date'] : null;
        $this->multiple_moving_dates = isset($request['multiple_moving_dates']) ? $request['multiple_moving_dates'] : null;
        $this->visit_date = isset($request['visit_date']) ? $request['visit_date'] : null;
        $this->time = isset($request['time']) ? $request['time'] : null;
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
            'multiple_moving_dates' => $this->multiple_moving_dates,
            'visit_date' => $this->visit_date,
            'time' => $this->time,
            'flexible_date' => $this->flexible_date,
            'one_day_advance' => $this->one_day_advance,
            'shift_in_2_days' => $this->shift_in_2_days,
        ];
    }
}
