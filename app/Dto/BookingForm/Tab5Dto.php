<?php

namespace App\Dto\BookingForm;

class Tab5Dto
{
    public readonly string $booking_id;
    public readonly ?string $full_address_to;
    public readonly ?string $size;
    public readonly ?string $floor_to;
    public readonly ?string $lift_to;
    public readonly ?string $distance_to;

    public function __construct($request)
    {

         $this->booking_id = $request['booking_id'];
        $this->full_address_to = json_encode($request['full_address_to'] ?? null); // Convert to JSON
        $this->size = isset($request['size']) ? json_encode($request['size']) : null; // Convert to JSON
        $this->floor_to = json_encode($request['floor_to'] ?? null); // Convert to JSON
        $this->lift_to = json_encode($request['lift_to'] ?? null); // Convert to JSON
        $this->distance_to = json_encode($request['distance_to'] ?? null); // Convert to JSON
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
