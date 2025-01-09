<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OnsiteCreateRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'mobile' => ['required', 'string', 'max:15', 'regex:/^\+?[0-9\- ]{7,15}$/'],
            'represantative' => 'nullable|array|exists:users,id',
            'to' => ['required', 'string', 'max:255'],
            'from' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'shift_date' => 'nullable|date|date_format:d-m-Y|after_or_equal:today',
            'visit_date' => 'nullable|date|date_format:d-m-Y|before_or_equal:moving_date',
            // 'shift_date' => ['required', 'date'],
            // 'visit_date' => [
            //     'required',
            //     'date',
            //     'before_or_equal:shift_date',
            // ],
            'note' => ['nullable', 'string', 'max:500'],
            'reminder_date' => ['nullable'],
            'reminder_note' => ['nullable', 'string', 'max:500'],
        ];
    }
}
