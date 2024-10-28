<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class Tab7Request extends FormRequest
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
            'company_id' => 'required|exists:companies,id',
            'services' => 'required|array',
            'services.*' => 'required|string|distinct',
            'amounts' => 'required|array',
            'amounts.*' => 'required|numeric|min:0',
            'quantities' => 'required|array',
            'quantities.*' => 'required|integer|min:1',
            'notes' => 'nullable|array',
            'notes.*' => 'nullable|string|max:255',
        ];
    }

    /**
     * Override the failed validation to check errors.
     */
    protected function failedValidation(Validator $validator)
    {
        throw new ValidationException($validator);
    }

}
