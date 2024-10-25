<?php

namespace App\Dto;

class BookingDto
{
    public readonly string $name;
    public readonly int $user_id;
    public readonly string $company_id;
    public readonly string $email;
    public readonly string $mobile_number;
    public readonly string $whatsaap;
    public readonly string $from;
    public readonly string $to;
    public readonly array $service_type;

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        $this->user_id = $request['user_id'];
        $this->name = $request['name'];
        $this->company_id = request()->company_id;
        $this->email = $request['email'];
        $this->mobile_number = $request['mobile_number'];
        $this->whatsaap = $request['whatsaap'];
        $this->from = $request['from'];
        $this->to = $request['to'];
        $this->service_type = $request['service_type'];
    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        return [
            'user_id' => $this->user_id,
            'name' => $this->name,
            'company_id' => $this->company_id,
            'email' => $this->email,
            'mobile_number' => $this->mobile_number,
            'whatsaap' => $this->whatsaap,
            'from' => $this->from,
            'to' => $this->to,
            'service_type' => $this->service_type,
        ];
    }
}
