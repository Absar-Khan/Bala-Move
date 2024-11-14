<?php

namespace App\Dto;

class CompleteBookingDto
{
    public ?string $booking_id;
    public ?string $completed;

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        $this->booking_id = isset($request['booking_id']) ? $request['booking_id'] : null;
        $this->completed = isset($request['completed']) ? $request['completed'] : null;
    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        $this->booking_id == null ?: $data['booking_id'] = $this->booking_id;
        $this->completed == null ?: $data['completed_at'] = $this->completed;

        return $data;
    }
}
