<?php

namespace App\Dto;

class ReviewsDto
{
    public ?string $user_id;
    public string $booking_id;
    public string $star;
    public string $message;

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        $this->user_id = isset($request['user_id']) ? $request['user_id'] : null;
        $this->booking_id = isset($request['booking_id']) ? $request['booking_id'] : null;
        $this->star = isset($request['star']) ? $request['star'] : null;
        $this->message = isset($request['message']) ? $request['message'] : null;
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
            'star' => $this->star,
            'message' => $this->message,
        ];
    }
}
