<?php

namespace App\Dto\BookingForm;

class Tab9Dto
{
    public readonly string $booking_id;
    public readonly ?string $amount;
    public readonly ?string $premium;
    public readonly ?string $type;

    public function __construct(array $request) {
        $this->booking_id = $request['booking_id'];
        $this->amount = $request['amount'] ?? null;
        $this->premium = $request['premium'] ?? null;
        $this->type = $request['type'] ?? null;
    }

    public static function fromRequest(array $request): self
    {
        return new self($request);
    }

    public function toArray(): array
    {
        return [
            'booking_id' => $this->booking_id,
            'amount' => $this->amount,
            'premium' => $this->premium,
            'type' => $this->type,
        ];
    }
}
