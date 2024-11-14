<?php

namespace App\Dto;

class DispatchNoteDto
{
    public ?string $booking_id;
    public ?string $dispatch;

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        $this->booking_id = isset($request['booking_id']) ? $request['booking_id'] : null;
        $this->dispatch = isset($request['dispatch']) ? $request['dispatch'] : null;
    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        $this->booking_id == null ?: $data['booking_id'] = $this->booking_id;
        $this->dispatch == null ?: $data['dispatch_note'] = $this->dispatch;

        return $data;
    }
}
