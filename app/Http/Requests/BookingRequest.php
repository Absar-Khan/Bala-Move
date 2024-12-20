<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class BookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function validationData(): array
    {
        return array_merge($this->all(), [
            'company_id' => $this->route('company_id'),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => 'nullable|integer|exists:users,id',
            'booking_id' => 'nullable|uuid',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'mobile_number' => 'nullable|numeric|digits_between:10,15',
            'whatsaap' => 'nullable|numeric|digits_between:10,15',
            'from' => 'required|string|max:255',
            'to' => 'required|string|max:255',
            'service_type' => 'required|array',
            'service_type.*' => 'required|string|max:255',
            'company_id' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name is required.',
            'name.string' => 'Name must be a string.',
            'name.max' => 'Name may not be greater than 255 characters.',
            'email.required' => 'Email is required.',
            'email.email' => 'Email must be a valid email address.',
            'email.max' => 'Email may not be greater than 255 characters.',
            'mobile_number.required' => 'Mobile number is required.',
            'mobile_number.string' => 'Mobile number must be a string.',
            'mobile_number.max' => 'Mobile number may not be greater than 20 characters.',
            'whatsaap.required' => 'WhatsApp number is required.',
            'whatsaap.string' => 'WhatsApp number must be a string.',
            'whatsaap.max' => 'WhatsApp number may not be greater than 20 characters.',
            'from.required' => 'From location is required.',
            'from.string' => 'From location must be a string.',
            'from.max' => 'From location may not be greater than 255 characters.',
            'to.required' => 'To location is required.',
            'to.string' => 'To location must be a string.',
            'to.max' => 'To location may not be greater than 255 characters.',
            'service_type.required' => 'Service type is required.',
            'service_type.array' => 'Service type must be an array.',
            'service_type.*.string' => 'Each service type must be a string.',
            'service_type.*.max' => 'Each service type may not be greater than 255 characters.',
        ];
    }
    protected function failedValidation(Validator $validator)
    {

        throw new ValidationException($validator);
    }
}
