<?php

namespace App\Dto;

use App\Constants\Constants;

class CompanyDto
{
    public ?string $user_id;
    public ?string $name;
    public ?string $owner_name;
    public ?string $ph_no;
    public ?string $email;
    public ?string $address;
    public ?string $tag_line;
    public ?string $domain;
    public $company_logo;
    public $stamp_sign;

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        $this->user_id = isset($request['user_id']) ? $request['user_id'] : null;
        $this->name = isset($request['company_name']) ? $request['company_name'] : null;
        $this->owner_name = isset($request['owner_name']) ? $request['owner_name'] : null;
        $this->ph_no = isset($request['contact_number']) ? $request['contact_number'] : null;
        $this->email = isset($request['email']) ? $request['email'] : null;
        $this->address = isset($request['address']) ? $request['address'] : null;
        $this->tag_line = isset($request['tag_line']) ? $request['tag_line'] : null;
        $this->domain = isset($request['domain']) ? $request['domain'] : null;
        $this->company_logo = isset(request()->company_logo) ? request()->company_logo : null;
        $this->stamp_sign = isset(request()->stamp_sign) ? request()->stamp_sign : null;
    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        $this->user_id == null ?: $data['user_id'] = $this->user_id;
        $this->name == null ?: $data['name'] = $this->name;
        $this->owner_name == null ?: $data['owner_name'] = $this->owner_name;
        $this->ph_no == null ?: $data['ph_no'] = $this->ph_no;
        $this->email == null ?: $data['email'] = $this->email;
        $this->address == null ?: $data['address'] = $this->address;
        $this->tag_line == null ?: $data['tag_line'] = $this->tag_line;
        $this->domain == null ?: $data['domain'] = $this->domain;
        $this->company_logo == null ?: $data['company_logo'] = $this->company_logo;
        $this->stamp_sign == null ?: $data['stamp_sign'] = $this->stamp_sign;

        return $data;
    }
}
