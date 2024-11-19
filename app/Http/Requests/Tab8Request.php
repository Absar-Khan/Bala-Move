<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class Tab8Request extends FormRequest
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
            'note_for_customer' => 'nullable|string|max:255',
            'note_for_company' => 'nullable|string|max:255',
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
