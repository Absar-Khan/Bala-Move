<?php

namespace App\Dto;

use App\Helper\BookingStatus;

class BookingDto
{
    public  ?string $name;
    public $user_id;
    public ?string $company_id;
    public ?string $email;
    public ?string $mobile_number;
    public ?string $whatsaap;
    public ?string $from;
    public ?string $address;
    public ?string $to;
    public ?string $status;
    public ?array $service_type;
    public $booking_id;
    public ?string $note;

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        $this->user_id = isset($request['user_id']) ? $request['user_id'] : null;
        $this->booking_id = isset($request['booking_id']) ? $request['booking_id'] : null;
        $this->address = isset($request['address']) ? $request['address'] : null;
        $this->name = isset($request['name']) ? $request['name'] : null;
        $this->note = isset($request['note']) ? $request['note'] : null;
        if (isset(request()->company_id)) {
            $this->company_id = request()->company_id;
        } else {
            $this->company_id = auth()->user() && auth()->user()->hasRole('company')
                ? auth()->user()->company_id
                : null;
        }
        $this->email = isset($request['email']) ? $request['email'] : null;
        $this->mobile_number = $request['mobile_number'];
        $this->whatsaap = $request['whatsaap'];
        $this->from = $request['from'];
        $this->to = $request['to'];
        $this->status = isset($request['status']) ? $request['status'] : BookingStatus::NEW->value;
        $this->service_type = isset($request['service_type']) ? $request['service_type'] : [];
    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        return [
            'booking_id' => $this->booking_id,
            'user_id' => $this->user_id,
            'name' => $this->name,
            'company_id' => $this->company_id,
            'address' => $this->address,
            'email' => $this->email,
            'mobile_number' => $this->mobile_number,
            'whatsaap' => $this->whatsaap,
            'from' => $this->from,
            'to' => $this->to,
            'status' => $this->status,
            'service_type' => $this->service_type,
            'note' => $this->note,

        ];
    }
}
