<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeUpdateRequest extends FormRequest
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
        $id = $this->route('employee');

        return [
            'username' => ['required', 'string', 'max:200', Rule::unique('users', 'username')->ignore($id)],
            'owner_name' => ['required', 'string', 'max:200'],
            'tag_line' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
            'contact_number' => ['required', 'array', 'min:1'],
            'contact_number.*' => ['required', 'string', 'max:15'],
            'file' => ['nullable', 'file', 'image'],

        ];
    }
}
