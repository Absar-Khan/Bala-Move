<?php

namespace App\Dto;

class BillDto
{
    public ?string $booking_id;
    public ?string $type;
    public ?string $date;
    public ?string $number;
    public ?string $name;
    public ?string $co;
    public ?string $mobile;
    public ?string $vehicle_number;
    public ?string $gst_number;
    public ?string $moving_date;
    public ?string $from_name;
    public ?string $from_details;
    public ?string $to_name;
    public ?string $to_details;
    public ?string $storage_gst_type;
    public ?string $freight_visibility;
    public ?float $freight_value;
    public ?string $packing_visibility;
    public ?float $packing_value;
    public ?string $loading_visibility;
    public ?float $loading_value;
    public ?string $unloading_visibility;
    public ?float $unloading_value;
    public ?string $unpacking_visibility;
    public ?float $unpacking_value;
    public ?string $insurance_visibility;
    public ?float $insurance_value;
    public ?string $car_visibility;
    public ?float $car_value;
    public ?string $storage_visibility;
    public ?float $storage_value;
    public ?string $gst_visibility;
    public ?string $gst_percentage;
    public ?string $remarks;
    public ?string $payment_type;
    public ?string $subtotal;
    public ?string $total;
    public ?string $status;
    public ?string $reminder;
    public ?string $note;
    public ?string $tag;

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct($request)
    {
        $this->booking_id = $request['booking_id'] ?? null;
        $this->date = $request['date'] ?? null;
        $this->type = $request['type'] ?? null;
        $this->number = $request['number'] ?? null;
        $this->name = $request['name'] ?? null;
        $this->co = $request['co'] ?? null;
        $this->mobile = $request['mobile'] ?? null;
        $this->vehicle_number = $request['vehicle_number'] ?? null;
        $this->gst_number = $request['gst_number'] ?? null;
        $this->moving_date = $request['moving_date'] ?? null;
        $this->from_name = $request['from_name'] ?? null;
        $this->from_details = $request['from_details'] ?? null;
        $this->to_name = $request['to_name'] ?? null;
        $this->to_details = $request['to_details'] ?? null;
        $this->storage_gst_type = $request['storage_gst_type'] ?? null;
        $this->freight_visibility = $request['freight_visibility'] ?? null;
        $this->freight_value = $request['freight_value'] ?? null;
        $this->packing_visibility = $request['packing_visibility']?? null;
        $this->packing_value = $request['packing_value'] ?? null;
        $this->loading_visibility = $request['loading_visibility'] ?? null;
        $this->loading_value = $request['loading_value'] ?? null;
        $this->unloading_visibility = $request['unloading_visibility'] ?? null;
        $this->unloading_value = $request['unloading_value'] ?? null;
        $this->unpacking_visibility = $request['unpacking_visibility'] ?? null;
        $this->unpacking_value = $request['unpacking_value'] ?? null;
        $this->insurance_visibility = $request['insurance_visibility'] ?? null;
        $this->insurance_value = $request['insurance_value'] ?? null;
        $this->car_visibility = $request['car_visibility'] ?? null;
        $this->car_value = $request['car_value'] ?? null;
        $this->storage_visibility = $request['storage_visibility'] ?? null;
        $this->storage_value = $request['storage_value'] ?? null;
        $this->gst_visibility = $request['gst_visibility'] ?? null;
        $this->gst_percentage = $request['gst_percentage'] ?? null;
        $this->remarks = $request['remarks'] ?? null;
        $this->payment_type = $request['payment_type'] ?? null;
        $this->total = $request['total'] ?? null;
        $this->subtotal = $request['subtotal'] ?? null;
        $this->reminder = isset($request['reminder']) ? $request['reminder'] : null;
        $this->note = isset($request['note']) ? $request['note'] : null;
        $this->tag = isset($request['tag']) ? $request['tag'] : null;
    }

    public static function fromRequest($request)
    {
        return new self($request);
    }

    public function toArray()
    {
        return [
            'booking_id' => $this->booking_id,
            'type' => $this->type,
            'date' => $this->date ? \Carbon\Carbon::createFromFormat('d-m-Y', $this->date)->format('Y-m-d') : null,
            'number' => $this->number,
            'name' => $this->name,
            'co' => $this->co,
            'mobile' => $this->mobile,
            'vehicle_number' => $this->vehicle_number,
            'gst_number' => $this->gst_number,
            'moving_date' => $this->moving_date? \Carbon\Carbon::createFromFormat('d-m-Y', $this->moving_date)->format('Y-m-d'):null,
            'from_name' => $this->from_name,
            'from_details' => $this->from_details,
            'to_name' => $this->to_name,
            'to_details' => $this->to_details,
            'storage_gst_type' => $this->storage_gst_type,
            'freight_visibility' => $this->freight_visibility,
            'freight_value' => $this->freight_value,
            'packing_visibility' => $this->packing_visibility,
            'packing_value' => $this->packing_value,
            'loading_visibility' => $this->loading_visibility,
            'loading_value' => $this->loading_value,
            'unloading_visibility' => $this->unloading_visibility,
            'unloading_value' => $this->unloading_value,
            'unpacking_visibility' => $this->unpacking_visibility,
            'unpacking_value' => $this->unpacking_value,
            'insurance_visibility' => $this->insurance_visibility,
            'insurance_value' => $this->insurance_value,
            'car_visibility' => $this->car_visibility,
            'car_value' => $this->car_value,
            'storage_visibility' => $this->storage_visibility,
            'storage_value' => $this->storage_value,
            'gst_visibility' => $this->gst_visibility,
            'gst_percentage' => $this->gst_percentage,
            'remarks' => $this->remarks,
            'payment_type' => $this->payment_type,
            'subtotal' => $this->subtotal,
            'total' => $this->total,
            'reminder' => $this->reminder ? \Carbon\Carbon::createFromFormat('d-m-Y', $this->reminder)->format('Y-m-d') : null,
            'note' => $this->note,
            'tag' => $this->tag,
        ];
    }
}
