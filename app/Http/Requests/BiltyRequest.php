<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BiltyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'booking_id' => 'required|exists:bookings,id',
            'lr_number' => 'nullable|string',
            'lr_date' => 'nullable|date',
            'from_location' => 'nullable|string',
            'to_location' => 'nullable|string',
            'vehicle_number' => 'nullable|string',
            'mobile_number' => 'nullable|string',
            'risk_carrier' => 'nullable|string',
            'consignor_name' => 'nullable|string',
            'consignor_pincode' => 'nullable|string',
            'consignor_address' => 'nullable|string',
            'consignor_mobile' => 'nullable|string',
            'consignor_gst' => 'nullable|string',
            'consignee_name' => 'nullable|string',
            'consignee_pincode' => 'nullable|string',
            'consignee_address' => 'nullable|string',
            'consignee_city' => 'nullable|string',
            'consignee_mobile' => 'nullable|string',
            'consignee_gst' => 'nullable|string',
            'goods_description' => 'nullable|string',
            'number' => 'nullable|string',
            'actual_weight' => 'nullable|numeric',
            'charged_weight' => 'nullable|numeric',
            'weight_unit' => 'nullable|string',
            'private_marks' => 'nullable|string',
            'note' => 'nullable|string',
            'insurance_company' => 'nullable|string',
            'policy_number' => 'nullable|string',
            'policy_date' => 'nullable|date',
            'insurance_amount' => 'nullable|numeric',
            'halting_amount' => 'nullable|numeric',
            'halting_per_day' => 'nullable|numeric',
            'freight' => 'nullable|numeric',
            'to_pay' => 'nullable|numeric',
            'payable_at' => 'nullable|string',
            'paid' => 'nullable|string',
            'packing' => 'nullable|string',
            'loading' => 'nullable|string',
            'unloading' => 'nullable|string',
            'other_charges' => 'nullable|numeric',
            'gst_payable' => 'nullable|string',
            'st_charge' => 'nullable|string',
            'gst_charge' => 'nullable|string',
            'invoice_number' => 'nullable|string',
            'goods_value' => 'nullable|string',
            'date' => 'nullable|string',
            'reminder' => 'nullable|date',
            'tag' => 'nullable|string|max:255',
            'car_condition_number' => 'nullable|string|max:255',
        ];
    }
}
