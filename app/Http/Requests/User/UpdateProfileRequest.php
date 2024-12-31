<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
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
        $userId = auth()->id();
        $currentEmail = auth()->user()->email;

        return [
            'owner_name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:200', Rule::unique('users', 'username')->ignore($userId)],
            'email' => ['required', 'email', 'max:200', function ($attribute, $value, $fail) use ($currentEmail) {
                if ($value !== $currentEmail) {
                    $fail('You cannot change your email. Please contact the admin!');
                }
            }],
            'about' => ['required', 'string', 'max:250'],
            'file' => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
            'contact_number' => ['required', 'array', 'min:1'],
            'contact_number.*' => ['required', 'string', 'max:15'],
            'city' => ['required', 'array'],
            'city.*' => ['required', 'string'],
            'gst_number' => ['required', 'string', 'max:15'],
            'number' => ['required', 'array', 'min:1'],
            'number.*' => ['required', 'string', 'max:15'],
            'address' => ['required', 'array', 'min:1'],
            'address.*' => ['required', 'string'],
            'upinumber' => ['nullable', 'array', 'min:1'],
            'upinumber.*' => ['nullable', 'string', 'max:15'],
            'phone_pay_number' => ['nullable', 'string', 'max:15'],
            'gpay_number' => ['nullable', 'string', 'max:15'],
            'paytm_number' => ['nullable', 'string', 'max:15'],
            'bank_user_name' => ['nullable', 'string'],
            'bank_name' => ['nullable', 'string'],
            'branch' => ['nullable', 'string'],
            'ac_number' => ['nullable', 'string'],
            'ifsc_code' => ['nullable', 'string'],
        ];
    }
}
