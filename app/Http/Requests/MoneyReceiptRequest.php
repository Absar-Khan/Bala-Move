<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MoneyReceiptRequest extends FormRequest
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
        // dd(request()->all());
        return [
            'booking_id' => 'required|string|max:255|exists:bookings,id',
            'name' => 'nullable|string|max:255',
            'move_from' => 'nullable|string|max:255',
            'move_to' => 'nullable|string|max:255',
            'payment_type' => 'nullable|string|in:advance,part,full',
            'payment_amount' => 'nullable|numeric|min:0',
            'blance' => 'nullable|numeric|min:0',
            'total' => 'nullable|numeric|min:0',
            'shifting_date' => 'nullable|date',
            'payment_mode' => 'nullable|string|in:cash,card,banktransfer,upi',
            'mobile_no' => 'nullable|string|max:15',
            'reminder' => 'nullable|date',
            'note' => 'nullable|string|max:255',
            'tag' => 'nullable|string|max:255',

        ];
    }
}
