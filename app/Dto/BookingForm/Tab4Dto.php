<?php

namespace App\Dto\BookingForm;

class Tab4Dto
{
    public readonly string $booking_id;
    public readonly ?string $full_address_from;
    public readonly ?string $size;
    public readonly ?string $floor_from;
    public readonly ?string $lift_from;
    public readonly ?string $distance_from;

    public function __construct($request)
    {
        $this->booking_id = $request['booking_id'];
        $this->full_address_from = json_encode($request['full_address_from'] ?? null);
        $this->size = json_encode($request['size'] ?? null);
        // $this->floor_from = $request['floor_from'][0]?? null;
        $this->floor_from = json_encode($request['floor_from'] ?? null);
        $this->lift_from = json_encode($request['lift_from'] ?? null);
        $this->distance_from = json_encode($request['distance_from'] ?? null);
    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        return [
            'booking_id' => $this->booking_id,
            'full_address_from' => $this->full_address_from,
            'size' => $this->size,
            'floor_from' => $this->floor_from,
            'lift_from' => $this->lift_from,
            'distance_from' => $this->distance_from,
        ];
    }
}
