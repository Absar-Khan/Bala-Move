<?php

namespace App\Dto;

class BookingDto
{
    // here create public properties same name with database column.
    public readonly string $name;
    public readonly int $user_id;
    public readonly ?int $job_no;

    public readonly string $company_id;
    public readonly string $email;
    public readonly string $mobile_number;
    public readonly string $whatsaap;
    public readonly string $from;
    public readonly string $to;
    public readonly array $service_type;
    // public $file;

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        // here add all fields which are comming from request and assign it to database column names

        $this->user_id = $request['user_id'];
        $this->company_id = $request['company_id'];
        $this->job_no = $request['job_no'] ?? null;
        $this->name = $request['name'];
        $this->email = $request['email'];
        $this->mobile_number = $request['mobile_number'];
        $this->whatsaap = $request['whatsaap'];
        $this->from = $request['from'];
        $this->to = $request['to'];
        $this->service_type = $request['service_type'];
        // $this->file = isset(request()->file) ? request()->file : null;
    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        return [
            'user_id' => $this->user_id,
            'company_id' => $this->company_id,
            'job_no' => $this->job_no,
            'name' => $this->name,
            'email' => $this->email,
            'mobile_number' => $this->mobile_number,
            'whatsaap' => $this->whatsaap,
            'from' => $this->from,
            'to' => $this->to,
            'service_type' => json_encode($this->service_type),
        ];
    }
}
