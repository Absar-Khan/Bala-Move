<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class Tab5Request extends FormRequest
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
    public function rules(): array
    {
        return [


             'booking_id' => 'required|exists:bookings,id',
            'company_id' => 'required|exists:companies,id',
            'full_address_to' => 'required|array',
            'full_address_to.*' => 'required|string|max:255',
            'size' => 'required|array',
            'size.*' => 'nullable|string|in:1BHK,2BHK,3BHK,4BHK,4BHK+',
             'floor_to' => 'required|array',
            'floor_to.*' => 'nullable|integer|between:1,50',
            'lift_to' => 'required|array',
            'lift_to.*' => 'nullable|string|max:255',
             'distance_to' => 'required|array',
            'distance_to.*' => 'nullable|string|max:255',
        ];
    }
    protected function failedValidation(Validator $validator)
    {

        throw new ValidationException($validator);
    }
}