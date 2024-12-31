<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BillRequest extends FormRequest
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
            'booking_id' => 'required|uuid|exists:bookings,id',
            'type' =>  'nullable|string|max:255',
            'date' => 'nullable|date',
            'number' => 'nullable|string|max:255',
            'name' => 'nullable|string|max:255',
            'co' => 'nullable|string|max:255',
            'mobile' => 'nullable|string|max:15',
            'vehicle_number' => 'nullable|string|max:50',
            'gst_number' => 'nullable|string|max:50',
            'moving_date' => 'nullable|date',
            'from_name' => 'nullable|string|max:255',
            'from_details' => 'nullable|string',
            'to_name' => 'nullable|string|max:255',
            'to_details' => 'nullable|string',
            'storage_gst_type' => 'nullable|string',
            'remarks' => 'nullable|string',
            'payment_type' => 'nullable|string|in:cash,bank,upi',
            'freight_visibility' => 'nullable|in:include,exclude,hide',
            'freight_value' => 'nullable|numeric|min:0',

            'packing_visibility' => 'nullable|in:include,exclude,hide',
            'packing_value' => 'nullable|numeric|min:0',

            'loading_visibility' => 'nullable|in:include,exclude,hide',
            'loading_value' => 'nullable|numeric|min:0',

            'unloading_visibility' => 'nullable|in:include,exclude,hide',
            'unloading_value' => 'nullable|numeric|min:0',

            'unpacking_visibility' => 'nullable|in:include,exclude,hide',
            'unpacking_value' => 'nullable|numeric|min:0',

            'insurance_visibility' => 'nullable|in:include,exclude,hide',
            'insurance_value' => 'nullable|numeric|min:0',

            'car_visibility' => 'nullable|in:include,exclude,hide',
            'car_value' => 'nullable|numeric|min:0',

            'storage_visibility' => 'nullable|in:include,exclude,hide',
            'storage_value' => 'nullable|numeric|min:0',

            'gst_visibility' => 'nullable|in:include,exclude',
            'gst_percentage' => 'nullable|in:0,5,12,18',
            'reminder' => 'nullable|date',
            'note' => 'nullable|string|max:255',
            'tag' => 'nullable|string|max:255',
        ];
    }
}
