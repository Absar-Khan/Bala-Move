<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class Tab2Request extends FormRequest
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
    //    dd( request()->all());
        return [
           'moving_date' => 'nullable|date|date_format:Y-m-d|after_or_equal:today',
           'visit_date' => 'nullable|date|date_format:Y-m-d|before_or_equal:moving_date',
            'multiple_moving_dates' => 'nullable|date|after_or_equal:today',
            'time' => 'nullable',Rule::in(['Morning', 'Afternoon', 'Evening']),
            'flexible_date' => 'nullable',
            'one_day_advance' => 'nullable',
            'shift_in_2_days' => 'nullable',
            'booking_id' => 'required|uuid|exists:bookings,id',
            'company_id' => 'nullable|uuid|exists:companies,id',
        ];
    }

    public function messages()
    {
        return [
            'booking_id.required' => 'Booking ID is required.',
            'company_id.required' => 'Company ID is required.',
            'moving_date.required' => 'Moving date is required.',
            'visit.required' => 'Visit date is required.',
            'time.required' => 'Time is required.',
            'flexible_date.boolean' => 'Flexible date must be true or false.',
            'one_day_advance.boolean' => 'One day advance packing must be true or false.',
            'shift_in_2_days.boolean' => 'Shifting in 2 days must be true or false.',
        ];
    }
    protected function failedValidation(Validator $validator)
    {

        throw new ValidationException($validator);
    }
}
