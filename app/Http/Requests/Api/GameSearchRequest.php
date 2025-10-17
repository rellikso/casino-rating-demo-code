<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class GameSearchRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string', 'max:255'],
            'game_type' => ['nullable', 'integer', 'exists:game_types,id'],

            // Pagination
            'page' => ['nullable', 'integer', 'min:1', 'prohibits:limit'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100', 'prohibits:limit'],
            'limit' => ['nullable', 'integer', 'min:1', 'prohibits:per_page,page'],
        ];
    }
}
