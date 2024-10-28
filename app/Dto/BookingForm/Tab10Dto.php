<?php

namespace App\Dto\BookingForm;

class Tab10Dto
{
    public readonly string $booking_id;
    public readonly string $save_or_quote;
    public readonly array $particulars;
    public readonly array $units;
    public readonly array $amounts;

    public function __construct(array $request)
    {
        $this->booking_id = $request['booking_id'];
        $this->save_or_quote = $request['save_or_quote'];
        $this->particulars = $request['particulars'] ?? [];
        $this->units = $request['units'] ?? [];
        $this->amounts = $request['amounts'] ?? [];
    }

    public static function fromRequest(array $request): self
    {
        return new self($request);
    }

    public function toArray(): array
    {
        return [
            'booking_id' => $this->booking_id,
            'save_or_quote' => $this->save_or_quote,
            'particulars' => $this->particulars,
            'units' => $this->units,
            'amounts' => $this->amounts,
        ];
    }
}
