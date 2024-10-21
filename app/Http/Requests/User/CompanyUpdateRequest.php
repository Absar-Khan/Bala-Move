<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CompanyUpdateRequest extends FormRequest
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
        $companyId = $this->route('company');

        return [
            'username' => ['required', 'string', 'max:200', Rule::unique('users', 'username')->ignore($companyId)],
            'owner_name' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string'],
            'tag_line' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($companyId)],
            'contact_number' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'domain' => ['required', 'url', 'max:255'],
        ];
    }
}
