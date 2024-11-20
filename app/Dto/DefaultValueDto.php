<?php

namespace App\Dto;

class DefaultValueDto
{
    public $user_id;
    public $startvalue;

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        $this->user_id = isset($request['user_id']) ? $request['user_id'] : null;
        $this->startvalue = isset($request['startvalue']) ? $request['startvalue'] : null;
    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        return [
            'user_id' => $this->user_id,
            'start_value' => $this->startvalue,
        ];
    }
}
