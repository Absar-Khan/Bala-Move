<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CompanyRequest extends FormRequest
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
            'username' => ['required', 'string', 'max:200', 'unique:users,username'],
            'owner_name' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string'],
            'company_logo' => ['required', 'file', 'image'],
            'stamp_sign' => ['required', 'file', 'image'],
            'tag_line' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'contact_number' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'domain' => ['required', 'url', 'max:255'],
        ];
    }
}
