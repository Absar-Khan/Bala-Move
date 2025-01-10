<?php

namespace App\Dto;

class BiltyDto
{
    public readonly string $booking_id;
    public ?string $lr_number;
    public ?string $lr_date;
    public ?string $from_location;
    public ?string $to_location;
    public ?string $vehicle_number;
    public ?string $mobile_number;
    public ?string $risk_carrier;
    public ?string $consignor_name;
    public ?string $consignor_pincode;
    public ?string $consignor_address;
    public ?string $consignor_mobile;
    public ?string $consignor_gst;
    public ?string $consignee_name;
    public ?string $consignee_pincode;
    public ?string $consignee_address;
    public ?string $consignee_city;
    public ?string $consignee_mobile;
    public ?string $consignee_gst;
    public ?string $goods_description;
    public ?string $number;
    public ?float $actual_weight;
    public ?float $charged_weight;
    public ?string $weight_unit;
    public ?string $private_marks;
    public ?string $note;
    public ?string $insurance_company;
    public ?string $policy_number;
    public ?string $policy_date;
    public ?float $insurance_amount;
    public ?float $halting_amount;
    public ?float $halting_per_day;
    public ?float $freight;
    public ?float $to_pay;
    public ?string $payable_at;
    public ?string $paid;
    public ?string $packing;
    public ?string $loading;
    public ?string $unloading;
    public ?string $other_charges;
    public ?string $gst_payable;
    public ?string $st_charge;
    public ?string $gst_charge;
    public ?string $total;
    public ?string $invoice_number;
    public ?string $goods_value;
    public ?string $date;
    public ?string $reminder;
    public ?string $tag;
    public ?string $car_condition_number;

    /**
     * Create a new DTO instance.
     *
     * @param  array  $request  The request data.
     */
    public function __construct($request)
    {
        $this->booking_id = $request['booking_id'];
        $this->lr_number = $request['lr_number'] ?? null;
        $this->lr_date = $request['lr_date'] ?? null;
        $this->from_location = $request['from_location'] ?? null;
        $this->to_location = $request['to_location'] ?? null;
        $this->vehicle_number = $request['vehicle_number'] ?? null;
        $this->mobile_number = $request['mobile_number'] ?? null;
        $this->risk_carrier = $request['risk_carrier'] ?? null;
        $this->consignor_name = $request['consignor_name'] ?? null;
        $this->consignor_pincode = $request['consignor_pincode'] ?? null;
        $this->consignor_address = $request['consignor_address'] ?? null;
        $this->consignor_mobile = $request['consignor_mobile'] ?? null;
        $this->consignor_gst = $request['consignor_gst'] ?? null;
        $this->consignee_name = $request['consignee_name'] ?? null;
        $this->consignee_pincode = $request['consignee_pincode'] ?? null;
        $this->consignee_address = $request['consignee_address'] ?? null;
        $this->consignee_city = $request['consignee_city'] ?? null;
        $this->consignee_mobile = $request['consignee_mobile'] ?? null;
        $this->consignee_gst = $request['consignee_gst'] ?? null;
        $this->goods_description = $request['goods_description'] ?? null;
        $this->number = $request['number'] ?? null;
        $this->actual_weight = $request['actual_weight'] ?? null;
        $this->charged_weight = $request['charged_weight'] ?? null;
        $this->weight_unit = $request['weight_unit'] ?? null;
        $this->private_marks = $request['private_marks'] ?? null;
        $this->note = $request['note'] ?? null;
        $this->insurance_company = $request['insurance_company'] ?? null;
        $this->policy_number = $request['policy_number'] ?? null;
        $this->policy_date = $request['policy_date'] ?? null;
        $this->insurance_amount = $request['insurance_amount'] ?? null;
        $this->halting_amount = $request['halting_amount'] ?? null;
        $this->halting_per_day = $request['halting_per_day'] ?? null;
        $this->freight = $request['freight'] ?? null;
        $this->to_pay = $request['to_pay'] ?? null;
        $this->payable_at = $request['payable_at'] ?? null;
        $this->paid = $request['paid'] ?? null;
        $this->packing = $request['packing'] ?? null;
        $this->loading = $request['loading'] ?? null;
        $this->unloading = $request['unloading'] ?? null;
        $this->other_charges = $request['other_charges'] ?? null;
        $this->gst_payable = $request['gst_payable'] ?? null;
        $this->st_charge = $request['st_charge'] ?? null;
        $this->gst_charge = $request['gst_charge'] ?? null;
        $this->total = $request['total'] ?? null;
        $this->invoice_number = $request['invoice_number'] ?? null;
        $this->goods_value = $request['goods_value'] ?? null;
        $this->date = $request['date'] ?? null;
        $this->reminder = isset($request['reminder']) ? $request['reminder'] : null;
        $this->tag = isset($request['tag']) ? $request['tag'] : null;
        $this->car_condition_number = isset($request['car_condition_number']) ? $request['car_condition_number'] : null;
    }

    /**
     * Create a DTO instance from the request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return self
     */
    public static function fromRequest($request)
    {
        return new self($request);
    }

    /**
     * Convert DTO to an array for saving in the database.
     *
     * @return array
     */
    public function toArray()
    {
        return [
            'booking_id' => $this->booking_id,
            'lr_number' => $this->lr_number,
            'lr_date' => $this->lr_date ? \Carbon\Carbon::createFromFormat('d-m-Y',$this->lr_date)->format('Y-m-d'):null,
            'from_location' => $this->from_location,
            'to_location' => $this->to_location,
            'vehicle_number' => $this->vehicle_number,
            'mobile_number' => $this->mobile_number,
            'risk_carrier' => $this->risk_carrier,
            'consignor_name' => $this->consignor_name,
            'consignor_pincode' => $this->consignor_pincode,
            'consignor_address' => $this->consignor_address,
            'consignor_mobile' => $this->consignor_mobile,
            'consignor_gst' => $this->consignor_gst,
            'consignee_name' => $this->consignee_name,
            'consignee_pincode' => $this->consignee_pincode,
            'consignee_address' => $this->consignee_address,
            'consignee_city' => $this->consignee_city,
            'consignee_mobile' => $this->consignee_mobile,
            'consignee_gst' => $this->consignee_gst,
            'goods_description' => $this->goods_description,
            'number' => $this->number,
            'actual_weight' => $this->actual_weight,
            'charged_weight' => $this->charged_weight,
            'weight_unit' => $this->weight_unit,
            'private_marks' => $this->private_marks,
            'note' => $this->note,
            'insurance_company' => $this->insurance_company,
            'policy_number' => $this->policy_number,
            'policy_date' => $this->policy_date ? \Carbon\Carbon::createFromFormat('d-m-Y',$this->policy_date)->format('Y-m-d'):null,
            'insurance_amount' => $this->insurance_amount,
            'halting_amount' => $this->halting_amount,
            'halting_per_day' => $this->halting_per_day,
            'freight' => $this->freight,
            'to_pay' => $this->to_pay,
            'payable_at' => $this->payable_at,
            'paid' => $this->paid,
            'packing' => $this->packing,
            'loading' => $this->loading,
            'unloading' => $this->unloading,
            'other_charges' => $this->other_charges,
            'gst_payable' => $this->gst_payable,
            'st_charge' => $this->st_charge,
            'gst_charge' => $this->gst_charge,
            'total' => $this->total,
            'invoice_number' => $this->invoice_number,
            'goods_value' => $this->goods_value,
            'date' => $this->date ?\Carbon\Carbon::createFromFormat('d-m-Y',$this->date)->format('Y-m-d'):null,
            'reminder' => $this->reminder ? \Carbon\Carbon::createFromFormat('d-m-Y', $this->reminder)->format('Y-m-d') : null,
            'tag' => $this->tag,
            'car_condition_number' => $this->car_condition_number,
        ];
    }
}
