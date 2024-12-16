<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReminderRequest extends FormRequest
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
            'booking_id' => ['required', 'uuid', 'exists:bookings,id'],
            'reminder_date' => ['required', 'date', 'max:200'],
            'action' => ['required', 'string', 'max:200'],
            'reminder_note' => ['required', 'string', 'max:255'],
            'time' => ['nullable', 'string', 'max:255'],
            'represantative' => 'required|array|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'booking_id.required' => 'Job number is required',
        ];
    }
}
