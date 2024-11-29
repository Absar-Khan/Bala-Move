<?php

namespace App\Dto\BookingForm;

class Tab4Dto
{
    public readonly string $booking_id;
    public readonly ?array $full_address_from;
    public readonly ?array $size;
    public readonly ?array $floor_from;
    public readonly ?array $lift_from;
    public readonly ?array $distance_from;
    public readonly ?string $note;
    public function __construct($request)
    {
        $this->booking_id = $request['booking_id'];
        $this->full_address_from =$request['full_address_from'] ?? null;
        $this->size = $request['size'] ?? null;
        // $this->floor_from = $request['floor_from'][0]?? null;
        $this->floor_from =$request['floor_from'] ?? null;
        $this->lift_from = $request['lift_from'] ?? null;
        $this->distance_from = $request['distance_from'] ?? null;
        $this->note = $request['note'] ?? null;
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
            'note' => $this->note,
        ];
    }
}
