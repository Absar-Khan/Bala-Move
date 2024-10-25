<?php

namespace App\Dto\BookingForm;

class Tab4Dto
{
    public readonly int $user_id;
    public readonly int $booking_id;
    public readonly string $full_address_from;
    public readonly ?array $size;
    public readonly ?int $floor_from;
    public readonly ?string $lift_from;
    public readonly ?string $distance_from;

    public function __construct($request)
    {
        $this->user_id = $request['user_id'];
        $this->booking_id = $request['booking_id'];
        $this->full_address_from = $request['full_address_from'];
        $this->size = $request['size'] ?? null;
        $this->floor_from = $request['floor_from'] ?? null;
        $this->lift_from = $request['lift_from'] ?? null;
        $this->distance_from = $request['distance_from'] ?? null;
    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        return [
            'user_id' => $this->user_id,
            'booking_id' => $this->booking_id,
            'full_address_from' => $this->full_address_from,
            'size' => $this->size,
            'floor_from' => $this->floor_from,
            'lift_from' => $this->lift_from,
            'distance_from' => $this->distance_from,
        ];
    }
}
