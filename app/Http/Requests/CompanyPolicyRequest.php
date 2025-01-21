<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompanyPolicyRequest extends FormRequest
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
            'user_id' => 'nullable|integer|exists:users,id',
            'company_id' => 'required|exists:companies,id',
            'content' => ['nullable'],
            'status' => ['nullable'],
            'terms' => ['nullable'],
        ];
    }
}
