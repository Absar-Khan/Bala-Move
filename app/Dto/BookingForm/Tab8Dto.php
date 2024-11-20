<?php

namespace App\Dto\BookingForm;

class Tab8Dto
{
    public readonly string $booking_id;
    public readonly ?string $note_for_customer;
    public readonly ?string $note_for_company;



    public function __construct(array $request)
    {
        $this->booking_id = $request['booking_id'];
        $this->note_for_customer = $request['note_for_customer'];
        $this->note_for_company = $request['note_for_company'];




    }

    public static function fromRequest(array $request): self
    {
        return new self($request);
    }

    public function toArray(): array
    {
        return [
            'booking_id' => $this->booking_id,
            'note_for_customer' => $this->note_for_customer,
            'note_for_company' => $this->note_for_company,

        ];
    }
}
