<?php

namespace App\Dto;

class CarConditionDto
{
    public  $booking_id;
    public ?string $name;
    public ?string $from;
    public ?string $to;
    public ?string $mobile_number;
    public ?string $email_id;
    public ?string $date;
    public ?string $number;
    public ?string $vehicle_type;
    public ?string $brand_name;
    public ?string $vehicle_number;
    public ?string $color;
    public ?string $kilometres;
    public ?string $dent_or_other_details;
    public ?string $owner_note;
    public  $accessories;
    public ?string $reminder;
    public ?string $note;
    public ?string $tag;
    public ?string $lr_number;


    /**
     * Create a new instance from the request.
     *
     * @param $request
     * @return self
     */
    public function __construct($request)
    {
        $this->booking_id = $request['booking_id'];
        $this->name = $request['name'] ?? null;
        $this->from = $request['from'] ?? null;
        $this->to = $request['to'] ?? null;
        $this->mobile_number = $request['mobile_number'] ?? null;
        $this->email_id = $request['email_id'] ?? null;
        $this->date = $request['date'] ?? null;
        $this->number = $request['number'] ?? null;
        $this->vehicle_type = $request['vehicle_type'] ?? null;
        $this->brand_name = $request['brand_name'] ?? null;
        $this->vehicle_number = $request['vehicle_number'] ?? null;
        $this->color = $request['color'] ?? null;
        $this->kilometres = $request['kilometres'] ?? null;
        $this->dent_or_other_details = $request['dent_details'] ?? null;
        $this->owner_note = $request['owner_notes'] ?? null;
        $this->accessories = $request['accessories'] ?? null;
        $this->reminder = $request['reminder'] ?? null;
        $this->note = $request['note'] ?? null;
        $this->tag = $request['tag'] ?? null;
        $this->lr_number = $request['lr_number'] ?? null;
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
            'date' => $this->date ? \Carbon\Carbon::createFromFormat('d-m-Y',$this->date)->format('Y-m-d'):null,
            'number' => $this->number,
            'vehicle_type' => $this->vehicle_type,
            'brand_name' => $this->brand_name,
            'vehicle_number' => $this->vehicle_number,
            'color' => $this->color,
            'kilometres' => $this->kilometres,
            'dent_or_other_details' => $this->dent_or_other_details,
            'owner_note' => $this->owner_note,
            'accessories' => json_encode($this->accessories),
            'reminder' => $this->reminder ? \Carbon\Carbon::createFromFormat('d-m-Y', $this->reminder)->format('Y-m-d') : null,
            'note' => $this->note,
            'tag' => $this->tag,
            'lr_number' => $this->lr_number,
        ];
    }
}
