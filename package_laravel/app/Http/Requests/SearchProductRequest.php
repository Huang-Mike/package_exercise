<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchProductRequest extends FormRequest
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
        return [
            'search' => ['required'],
        ];
    }

    /**
     * Custom error messages for the defined rules.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'search.required' => '搜尋條件是必填的。',
        ];
    }
}
