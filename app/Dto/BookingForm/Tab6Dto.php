<?php

namespace App\Dto\BookingForm;

class Tab6Dto
{
    public readonly string $booking_id;
    public readonly ?string $special_items;
    public readonly ?string $special_item_details;

    public function __construct(array $request)
    {
        $this->booking_id = $request['booking_id'];
        $this->special_items = $request['special_items'] ?? null;
        $this->special_item_details = $request['special_item_details'] ?? null;
    }

    public static function fromRequest(array $request)
    {
        return new self($request);
    }

    public function toArray()
    {
        return [
            'booking_id' => $this->booking_id,
            'special_items' => $this->special_items,
            'special_item_details' => $this->special_item_details,
        ];
    }
}
