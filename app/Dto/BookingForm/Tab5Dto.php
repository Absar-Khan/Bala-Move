<?php

namespace App\Dto\BookingForm;

class Tab5Dto
{
    public readonly string $booking_id;
    public readonly ?array $full_address_to;
    public readonly ?array $size;
    public readonly ?array $floor_to;
    public readonly ?array $lift_to;
    public readonly ?array $distance_to;
    public readonly ?string $note;

    public function __construct($request)
    {

         $this->booking_id = $request['booking_id'];
        $this->full_address_to = $request['full_address_to'] ?? null;
        $this->size = $request['size'] ?? null;
        $this->floor_to = $request['floor_to'] ?? null;
        $this->lift_to = $request['lift_to'] ?? null;
        $this->distance_to = $request['distance_to'] ?? null;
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
            'full_address_to' => $this->full_address_to,
            'size' => $this->size,
            'floor_to' => $this->floor_to,
            'lift_to' => $this->lift_to,
            'distance_to' => $this->distance_to,
            'note' => $this->note,
        ];
    }
}
