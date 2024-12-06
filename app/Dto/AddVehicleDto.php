<?php

namespace App\Dto;

class AddVehicleDto
{
    public ?string $booking_id;
    public ?string $vehicle_number;
    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        $this->booking_id = isset($request['booking_id']) ? $request['booking_id'] : null;
        $this->vehicle_number = isset($request['vehicle_number']) ? $request['vehicle_number'] : null;
    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        $this->booking_id == null ?: $data['booking_id'] = $this->booking_id;
        $this->vehicle_number == null ?: $data['vehicle_number'] = $this->vehicle_number;
        return $data;
    }
}
