<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class CategorySearchRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'filter_field' => ['nullable', 'string'],
            'filter_value' => ['nullable', 'string'],

            'per_page' => ['nullable', 'integer', 'min:1', 'max:100', 'prohibits:limit'],
            'page' => ['nullable', 'integer', 'min:1', 'prohibits:limit'],
            'limit' => ['nullable', 'integer', 'min:1', 'prohibits:per_page,page'],
            'locale' => ['nullable', 'string', 'in:'.implode(',', config('languages'))],
        ];
    }
}
