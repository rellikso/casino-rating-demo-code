<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class PlatformSearchRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string', 'max:255', 'exists:platforms,title'],

            // Pagination
            'page' => ['nullable', 'integer', 'min:1', 'prohibits:limit'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100', 'prohibits:limit'],
            'limit' => ['nullable', 'integer', 'min:1', 'prohibits:per_page,page'],
        ];
    }
}