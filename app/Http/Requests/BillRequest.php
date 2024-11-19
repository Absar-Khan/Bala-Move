<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BillRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'move_from' => 'required|string|max:255',
            'move_to' => 'required|string|max:255',
            'payment_type' => 'required|string|in:advance,part,full',
            'payment_amount' => 'required|numeric|min:0',
            'blance' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'shifting_date' => 'required|date',
            'payment_mode' => 'required|string|in:cash,card,banktransfer,upi',
            'co' => 'nullable|string|max:255',
            'mobile_no' => 'nullable|string|max:15',
            'vehicle_no' => 'nullable|string|max:20',
            'gst_no' => 'nullable|string|max:20',
            'from' => 'nullable|string|max:255',
            'to' => 'nullable|string|max:255',
        ];
    }
}
