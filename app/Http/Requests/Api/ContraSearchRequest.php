<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class ContraSearchRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string'],

            'per_page' => ['nullable', 'integer', 'min:1', 'max:100', 'prohibits:limit'],
            'page' => ['nullable', 'integer', 'min:1', 'prohibits:limit'],
            'limit' => ['nullable', 'integer', 'min:1', 'prohibits:per_page,page'],
        ];
    }
}
