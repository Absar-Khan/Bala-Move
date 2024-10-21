<?php

namespace App\Dto;

use Illuminate\Support\Facades\Hash;

class UserDto
{
    public ?string $username;
    public ?string $name;
    public ?string $email;
    public ?string $mobile_number;
    public ?string $about;
    public ?string $password;
    public ?string $type;
    public ?string $company_id;
    public $company_logo;

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        $this->username = isset($request['username']) ? $request['username'] : null;
        $this->name = isset($request['owner_name']) ? $request['owner_name'] : null;
        $this->email = isset($request['email']) ? $request['email'] : null;
        $this->mobile_number = isset($request['contact_number']) ? $request['contact_number'] : null;
        $this->about = isset($request['tag_line']) ? $request['tag_line'] : null;
        $this->password = isset($request['password']) ? $request['password'] : null;
        $this->type = isset($request['type']) ? $request['type'] : null;
        $this->company_id = isset($request['company_id']) ? $request['company_id'] : null;
        $this->company_logo = isset(request()->company_logo) ? request()->company_logo : null;
    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        $this->username == null ?: $data['username'] = $this->username;
        $this->name == null ?: $data['name'] = $this->name;
        $this->email == null ?: $data['email'] = $this->email;
        $this->mobile_number == null ?: $data['mobile_number'] = $this->mobile_number;
        $this->about == null ?: $data['about'] = $this->about;
        $this->password == null ?: $data['password'] = Hash::make($this->password);
        $this->type == null ?: $data['type'] = $this->type;
        $this->company_id == null ?: $data['company_id'] = $this->company_id;
        $this->company_logo == null ?: $data['image'] = $this->company_logo;

        return $data;
    }
}
