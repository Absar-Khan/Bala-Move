<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class Tab4Request extends FormRequest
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
            'full_address_from' => 'nullable|array',
            'full_address_from.*' => 'nullable|string|max:255',
            'size' => 'nullable|array',
            'size.*' => 'nullable|string|in:1BHK,2BHK,3BHK,4BHK,4BHK+,N/A',
             'floor_from' => 'nullable|array',
            'floor_from.*' => 'nullable|integer|between:1,50',
            'lift_from' => 'nullable|array',
            'lift_from.*' => 'nullable|string|max:255',
             'distance_from' => 'nullable|array',
            'distance_from.*' => 'nullable|string|max:255',
            'note' => 'nullable|string|max:255',
        ];

    }
    protected function failedValidation(Validator $validator)
    {

        throw new ValidationException($validator);
    }
}
