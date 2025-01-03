<?php

namespace App\Dto;

use Illuminate\Support\Facades\Hash;

class UserDto
{
    public ?string $username;
    public ?string $name;
    public ?string $email;
    public ?string $domain;
    public ?string $mobile_number;
    public ?string $about;
    public ?string $password;
    public ?string $type;
    public ?string $company_id;
    public ?array $address;
    public ?array $address_number;
    public ?array $city;
    public ?array $city_number;
    public ?array $upinumber;
    public ?string $gst_number;
    public ?string $phone_pay_number;
    public ?string $gpay_number;
    public ?string $paytm_number;
    public ?string $bank_user_name;
    public ?string $bank_name;
    public ?string $branch;
    public ?string $ac_number;
    public ?string $ifsc_code;
    public $file;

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
        $this->domain = isset($request['domain']) ? $request['domain'] : null;
        $this->mobile_number = isset($request['contact_number']) ? $request['contact_number'] : null;
        $this->about = isset($request['tag_line']) ? $request['tag_line'] : null;
        $this->password = isset($request['password']) ? $request['password'] : null;
        $this->type = isset($request['type']) ? $request['type'] : null;
        $this->company_id = isset($request['company_id']) ? $request['company_id'] : null;
        $this->file = isset(request()->file) ? request()->file : null;
        $this->address = isset($request['address']) ? $request['address'] : null;
        $this->address_number = isset($request['address_number']) ? $request['address_number'] : null;
        $this->gst_number = isset($request['gst_number']) ? $request['gst_number'] : null;
        $this->city = isset($request['city']) ? $request['city'] : null;
        $this->city_number = isset($request['city_number']) ? $request['city_number'] : null;
        $this->upinumber = isset($request['upinumber']) ? $request['upinumber'] : null;
        $this->phone_pay_number = isset($request['phone_pay_number']) ? $request['phone_pay_number'] : null;
        $this->gpay_number = isset($request['gpay_number']) ? $request['gpay_number'] : null;
        $this->paytm_number = isset($request['paytm_number']) ? $request['paytm_number'] : null;
        $this->bank_user_name = isset($request['bank_user_name']) ? $request['bank_user_name'] : null;
        $this->bank_name = isset($request['bank_name']) ? $request['bank_name'] : null;
        $this->branch = isset($request['branch']) ? $request['branch'] : null;
        $this->ac_number = isset($request['ac_number']) ? $request['ac_number'] : null;
        $this->ifsc_code = isset($request['ifsc_code']) ? $request['ifsc_code'] : null;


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
        $this->domain == null ?: $data['domain'] = $this->domain;
        $this->mobile_number == null ?: $data['mobile_number'] = $this->mobile_number;
        $this->about == null ?: $data['about'] = $this->about;
        $this->password == null ?: $data['password'] = Hash::make($this->password);
        $this->type == null ?: $data['type'] = $this->type;
        $this->company_id == null ?: $data['company_id'] = $this->company_id;
        $this->file == null ?: $data['image'] = $this->file;
        $this->address == null ?: $data['address'] = $this->address;
        $this->address_number == null ?: $data['address_number'] = $this->address_number;
        $this->gst_number == null ?: $data['gst_number'] = $this->gst_number;
        $this->city == null ?: $data['city'] = $this->city;
        $this->city_number == null ?: $data['city_number'] = $this->city_number;
        $this->upinumber == null ?: $data['upinumber'] = $this->upinumber;
        $this->phone_pay_number == null ?: $data['phone_pay_number'] = $this->phone_pay_number;
        $this->gpay_number == null ?: $data['gpay_number'] = $this->gpay_number;
        $this->paytm_number == null ?: $data['paytm_number'] = $this->paytm_number;
        $this->bank_user_name == null ?: $data['bank_user_name'] = $this->bank_user_name;
        $this->bank_name == null ?: $data['bank_name'] = $this->bank_name;
        $this->branch == null ?: $data['branch'] = $this->branch;
        $this->ac_number == null ?: $data['ac_number'] = $this->ac_number;
        $this->ifsc_code == null ?: $data['ifsc_code'] = $this->ifsc_code;
        return $data;
    }
}
