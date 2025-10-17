<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class BonusSearchRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'promocode' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string'],
            'bonus_type_id' => ['nullable', 'exists:bonus_types,id'],
            'in_stories_presence' => ['nullable', 'boolean'],

            'per_page' => ['nullable', 'integer', 'min:1', 'max:100', 'prohibits:limit'],
            'page' => ['nullable', 'integer', 'min:1', 'prohibits:limit'],
            'limit' => ['nullable', 'integer', 'min:1', 'prohibits:per_page,page'],

            'order_by' => ['nullable', 'string', 'in:wagering,created_at'],
            'order_direction' => ['nullable', 'string', 'in:asc,desc'],
        ];
    }
}
