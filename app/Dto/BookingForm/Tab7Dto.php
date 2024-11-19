<?php

namespace App\Dto\BookingForm;

class Tab7Dto
{
    public readonly ?string $booking_id;

    public ?array $services;
    public ?array $amounts;
    public ?array $quantities;
    public ?array $notes;

    public function __construct(array $request)
    {
        $this->booking_id = $request['booking_id'];

        $this->services = $request['services'];
        $this->amounts = $request['amounts'];
        $this->quantities = $request['quantities'];
        $this->notes = $request['notes'] ?? [];
    }

    public static function fromRequest(array $request): self
    {
        return new self($request);
    }

    public function toArray(): array
    {
        return [
            'booking_id' => $this->booking_id,
            'services' => $this->services,
            'amounts' => $this->amounts,
            'quantities' => $this->quantities,
            'notes' => $this->notes,
        ];
    }
}
