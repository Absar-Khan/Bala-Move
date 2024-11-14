<?php

namespace App\Dto;

class AddCrew
{
    public ?string $booking_id;
    public ?string $name;

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        $this->booking_id = isset($request['booking_id']) ? $request['booking_id'] : null;
        $this->name = isset($request['name']) ? $request['name'] : null;
    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        $this->booking_id == null ?: $data['booking_id'] = $this->booking_id;
        $this->name == null ?: $data['crew_name'] = $this->name;

        return $data;
    }
}
