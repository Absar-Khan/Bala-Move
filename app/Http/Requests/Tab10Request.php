<?php

namespace App\Http\Requests;

use App\Helper\BookingStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
class Tab10Request extends FormRequest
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
            'booking_id' => 'required|exists:bookings,id',
            'company_id' => 'required|exists:companies,id',
            'save_or_quote' => 'required|in:' . implode(',', [
                BookingStatus::SAVED->value,
                BookingStatus::QUOTED->value
            ]),
            'particulars.*' => 'nullable|string|max:255',
            'units.*' => 'nullable|numeric',
            'amounts.*' => 'nullable|string|max:255',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new ValidationException($validator);
    }
}
