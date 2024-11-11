<?php

namespace App\Dto;

class SignatureDto
{

    public $file;

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        $this->file = isset(request()->file) ? request()->file : null;

    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        return [

            'file' => $this->file
        ];
    }
}
