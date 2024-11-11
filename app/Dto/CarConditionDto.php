<?php

namespace App\Dto;

class CarConditionDto
{
    public $booking_id;
    public $name;
    public $from;
    public $to;
    public $mobile_number;
    public $email_id;
    public $date;
    public $vehicle_type;
    public $brand_name;
    public $vehicle_number;
    public $color;
    public $kilometres;
    public $dent_or_other_details;
    public $owner_note;
    public $accessories;

    /**
     * Create a new instance from the request.
     *
     * @param $request
     * @return self
     */
    public function __construct($request)
    {
        $this->booking_id = $request['booking_id'];
        $this->name = $request['name'];
        $this->from = $request['from'];
        $this->to = $request['to'];
        $this->mobile_number = $request['mobile_number'];
        $this->email_id = $request['email_id'];
        $this->date = $request['date'];
        $this->vehicle_type = $request['vehicle_type'];
        $this->brand_name = $request['brand_name'];
        $this->vehicle_number = $request['vehicle_number'];
        $this->color = $request['color'];
        $this->kilometres = $request['kilometres'];
        $this->dent_or_other_details = $request['dent_details'];
        $this->owner_note = $request['owner_notes'];
        $this->accessories = $request['accessories'];
    }

    /**
     * Create a DTO instance from the incoming request.
     *
     * @param $request
     * @return self
     */
    public static function fromRequest($request)
    {
        return new self($request);
    }

    /**
     * Convert the DTO to an array.
     *
     * @return array
     */
    public function toArray()
    {
        return [
            'booking_id' => $this->booking_id,
            'name' => $this->name,
            'from' => $this->from,
            'to' => $this->to,
            'mobile_number' => $this->mobile_number,
            'email_id' => $this->email_id,
            'date' => $this->date,
            'vehicle_type' => $this->vehicle_type,
            'brand_name' => $this->brand_name,
            'vehicle_number' => $this->vehicle_number,
            'color' => $this->color,
            'kilometres' => $this->kilometres,
            'dent_or_other_details' => $this->dent_or_other_details,
            'owner_note' => $this->owner_note,
            'accessories' => json_encode($this->accessories),
        ];
    }
}
