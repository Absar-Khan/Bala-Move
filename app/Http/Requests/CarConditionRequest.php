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
        // dd(request()->all());
        return [
            'booking_id' => 'required|uuid|exists:bookings,id',
            'name' => 'nullable|string|max:255',
            'from' => 'nullable|string|max:255',
            'to' => 'nullable|string|max:255',
            'mobile_number' => 'nullable|numeric|digits_between:10,15',
            'email_id' => 'nullable|email|max:255',
            'date' => 'nullable|date',
            'number' => 'nullable|integer',
            'vehicle_type' => 'nullable|string|max:255',
            'brand_name' => 'nullable|string|max:255',
            'vehicle_number' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:255',
            'kilometres' => 'nullable|integer',
            'accessories' => 'nullable|array',
            'accessories.*' => 'string',
            'dent_details' => 'nullable|string',
            'owner_notes' => 'nullable|string',
            'reminder' => 'nullable|date',
            'note' => 'nullable|string|max:255',
            'tag' => 'nullable|string|max:255',
            'lr_number' => 'nullable|string|max:255',
        ];
    }


    /**
     * Prepare the data for validation
     */
    protected function prepareForValidation() {}
}
