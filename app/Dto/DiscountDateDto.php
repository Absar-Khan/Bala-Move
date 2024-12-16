<?php

namespace App\Dto;

class DiscountDateDto
{
    public ?string $company_id;
    public ?array $discount_date;


    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        $this->company_id = isset($request['company_id']) ? $request['company_id'] : null;
        $this->discount_date = isset($request['discount_date']) ? $request['discount_date'] : null;
    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        return [
            'company_id' => $this->company_id,
            'discount_date' =>json_encode( $this->discount_date),
        ];
    }
}
