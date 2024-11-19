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
    public $co;
    public $mobile_no;
    public $vehicle_no;
    public $gst_no;
    public $from;
    public $to;

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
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
        $this->co = isset($request['co']) ? $request['co'] : null;
        $this->mobile_no = isset($request['mobile_no']) ? $request['mobile_no'] : null;
        $this->vehicle_no = isset($request['vehicle_no']) ? $request['vehicle_no'] : null;
        $this->gst_no = isset($request['gst_no']) ? $request['gst_no'] : null;
        $this->from = isset($request['from']) ? $request['from'] : null;
        $this->to = isset($request['to']) ? $request['to'] : null;
    }

    public static function fromRequest($request)
    {
        return new self($request);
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
            'co' => $this->co,
            'mobile_no' => $this->mobile_no,
            'vehicle_no' => $this->vehicle_no,
            'gst_no' => $this->gst_no,
            'from' => $this->from,
            'to' => $this->to,

        ];
    }

}
