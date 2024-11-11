<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CarConditionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [
            'booking_id' => 'required|uuid|exists:bookings,id',
            'name' => 'required|string|max:255',
            'from' => 'required|string|max:255',
            'to' => 'required|string|max:255',
            'mobile_number' => 'required|numeric|digits_between:10,15',
            'email_id' => 'required|email|max:255',
            'date' => 'required|date',
            'vehicle_type' => 'required|string|max:255',
            'brand_name' => 'required|string|max:255',
            'vehicle_number' => 'required|string|max:255',
            'color' => 'required|string|max:255',
            'kilometres' => 'required|integer',
            'accessories' => 'nullable|array',
            'accessories.*' => 'string',
            'dent_details' => 'nullable|string',
            'owner_notes' => 'nullable|string',
        ];
    }


    /**
     * Prepare the data for validation
     */
    protected function prepareForValidation() {}
}
