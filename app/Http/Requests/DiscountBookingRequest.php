<?php

namespace App\Http\Requests;

use App\Helper\BookingStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Response;

class DiscountBookingRequest extends FormRequest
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

        $rules = [
            'booking_id' => [
                'required',
                'uuid',
                'exists:bookings,id',
            ],
            'status_change' => [
                'required',
                Rule::in(BookingStatus::cases()),
            ],
        ];
        if ($this->input('moving_date')) {
            $rules['moving_date'] = 'required|date';
        }
        if ($this->input('discount')) {
            $rules['discount'] = 'nullable|integer|min:0|max:100';
        }
        return $rules;
    }

    /**
     * @param Validator $Validator
     * @throws ValidationException
     */
    protected function failedValidation(Validator $Validator)
    {
        $Response = new Response(["message" => "The given data was invalid.", "errors" => $Validator->errors()], Response::HTTP_BAD_REQUEST);
        throw new ValidationException($Validator, $Response);
    }
}
