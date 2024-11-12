<?php

namespace App\Dto;

class RepresentativeDto
{
    public $represantative;
    public $booking_id;

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        $this->represantative = isset($request['represantative']) ? $request['represantative'] : null;
        $this->booking_id = isset($request['booking_id']) ? $request['booking_id'] : null;
    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        return [
            'represantative' => $this->represantative,
            'booking_id' => $this->booking_id,
        ];
    }
}
