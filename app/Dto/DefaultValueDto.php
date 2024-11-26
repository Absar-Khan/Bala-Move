<?php

namespace App\Dto;

class DefaultValueDto
{
    public $user_id;
    public $billvalue;
    public $moneyreceiptvalue;
    public $biltyvalue;
    public $quotationvalue;


    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        $this->user_id = isset($request['user_id']) ? $request['user_id'] : null;
        $this->billvalue = isset($request['billvalue']) ? $request['billvalue'] : null;
        $this->moneyreceiptvalue = isset($request['moneyreceiptvalue']) ? $request['moneyreceiptvalue'] : null;
        $this->biltyvalue = isset($request['biltyvalue']) ? $request['biltyvalue'] : null;
        $this->quotationvalue = isset($request['quotationvalue']) ? $request['quotationvalue'] : null;
    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        return [
            'user_id' => $this->user_id,
            'bill_value' => $this->billvalue,
            'money_receipt_value' => $this->moneyreceiptvalue,
            'bilty_value' => $this->biltyvalue,
            'quotation_value' => $this->quotationvalue,
        ];
    }
}
