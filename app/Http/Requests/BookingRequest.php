<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookingRequest extends FormRequest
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
        // dd(request()->all());
        return [
            'company_id' => 'required|exists:companies,id',
            'user_id' => 'required|integer|exists:users,id',
            'job_no' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'mobile_number' => 'required|string|max:20',
            'whatsaap' => 'required|string|max:20',
            'from' => 'required|string|max:255',
            'to' => 'required|string|max:255',
            'service_type' => 'required|array',
            'service_type.*' => 'string|max:255',
        ];
    }
    public function messages(): array
    {
        return [
            'company_id.required' => 'The company ID is required.',
            'company_id.exists' => 'The selected company does not exist.',
            'user_id.required' => 'The user ID is required.',
            'user_id.exists' => 'The selected user does not exist.',
            'job_no.max' => 'Job number may not be greater than 255 characters.',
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
}
