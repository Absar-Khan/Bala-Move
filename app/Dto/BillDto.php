<?php

namespace App\Dto;

class BillDto
{

    public $booking_id;
    public $name;
    public $move_from;
    public $move_to;
    public $payment_type;
    public $payment_amount;
    public $blance;
    public $total;
    public $shifting_date;
    public $payment_mode;
    public $mobile_no;
    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        //dd($request);
        $this->booking_id = isset($request['booking_id']) ? $request['booking_id'] : null;
        $this->name = isset($request['name']) ? $request['name'] : null;
        $this->move_from = isset($request['move_from']) ? $request['move_from'] : null;
        $this->move_to = isset($request['move_to']) ? $request['move_to'] : null;
        $this->payment_type = isset($request['payment_type']) ? $request['payment_type'] : null;
        $this->payment_amount = isset($request['payment_amount']) ? $request['payment_amount'] : null;
        $this->blance = isset($request['blance']) ? $request['blance'] : null;
        $this->total = isset($request['total']) ? $request['total'] : null;
        $this->shifting_date = isset($request['shifting_date']) ? $request['shifting_date'] : null;
        $this->payment_mode = isset($request['payment_mode']) ? $request['payment_mode'] : null;
        $this->mobile_no = isset($request['mobile_no']) ? $request['mobile_no'] : null;
    }

    public static function fromRequest($request)
    {

        return new self($request);
        dd($request);
    }

    public function toArray()
    {
        return [
            'booking_id' => $this->booking_id,
            'name' => $this->name,
            'move_from' => $this->move_from,
            'move_to' => $this->move_to,
            'payment_type' => $this->payment_type,
            'payment_amount' => $this->payment_amount,
            'blance' => $this->blance,
            'total' => $this->total,
            'shifting_date' => $this->shifting_date,
            'payment_mode' => $this->payment_mode,
            'mobile_no' => $this->mobile_no,
        ];
    }
}
