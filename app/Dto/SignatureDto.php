<?php

namespace App\Dto;

class SignatureDto
{

    public $signatureData;
    public $email;
    public $name;
    public $phone;

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        $this->signatureData = isset($request['signatureData']) ? $this->decodeBase64($request['signatureData']) : null;
        $this->email = $request['email'];
        $this->phone = $request['phone'];
        $this->name = $request['name'];
    }
    private function decodeBase64($base64Data)
    {
        $encodedData = preg_replace('/^data:image\/\w+;base64,/', '', $base64Data);
        return base64_decode($encodedData);
    }
    public static function fromRequest($request)
    {


        return new self($request);
    }


    public function toArray()
    {

        // dd(request()->all());
        return [

            'sig_name' => $this->name,
            'sig_email' => $this->email,
            'sig_contact' => $this->phone,
            'signature' => $this->signatureData,
        ];
    }
}
