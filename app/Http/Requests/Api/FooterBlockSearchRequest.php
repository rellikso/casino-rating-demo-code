<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class FooterBlockSearchRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Поля перевода
            'title' => ['nullable', 'string'],
            'footer_block_type_id' => ['nullable', 'numeric', 'exists:footer_blocks,footer_block_type_id'],

            // Пагинация
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100', 'prohibits:limit'],
            'page' => ['nullable', 'integer', 'min:1', 'prohibits:limit'],
            'limit' => ['nullable', 'integer', 'min:1', 'prohibits:per_page,page'],
        ];
    }
}
