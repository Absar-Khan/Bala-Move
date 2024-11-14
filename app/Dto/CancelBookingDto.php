<?php

namespace App\Dto;

class CancelBookingDto
{
    public ?string $booking_id;

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        $this->booking_id = isset($request['booking_id']) ? $request['booking_id'] : null;
    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        $this->booking_id == null ?: $data['booking_id'] = $this->booking_id;

        return $data;
    }
}
