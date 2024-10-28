<?php

namespace App\Dto\BookingForm;

class Tab5Dto
{
    public readonly string $booking_id;
    public readonly string $full_address_to;
    public readonly ?string $size;
    public readonly ?int $floor_to;
    public readonly ?string $lift_to;
    public readonly ?string $distance_to;

    public function __construct($request)
    {
        $this->booking_id = $request['booking_id'];
        $this->full_address_to = $request['full_address_to'];
        $this->size = isset($request['size']) ? implode(',', $request['size']) : null;
        $this->floor_to = $request['floor_to'] ?? null;
        $this->lift_to = $request['lift_to'] ?? null;
        $this->distance_to = $request['distance_to'] ?? null;
    }


    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        return [
            'booking_id' => $this->booking_id,
            'full_address_to' => $this->full_address_to,
            'size' => $this->size,
            'floor_to' => $this->floor_to,
            'lift_to' => $this->lift_to,
            'distance_to' => $this->distance_to,
        ];
    }
}
