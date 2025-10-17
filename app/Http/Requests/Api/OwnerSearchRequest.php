<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OAT;

class OwnerSearchRequest extends FormRequest
{
    #[OAT\Schema(
        schema: 'OwnerSearchRequest',
        properties: [
            new OAT\Property(property: 'name', type: 'string', maxLength: 255),
            new OAT\Property(property: 'active', type: 'integer', enum: [0, 1]),
            new OAT\Property(property: 'page', type: 'integer', minimum: 1),
            new OAT\Property(property: 'per_page', type: 'integer', minimum: 1, maximum: 100),
            new OAT\Property(property: 'limit', type: 'integer', minimum: 1),
        ]
    )]
    public function rules(): array
    {
        return [
            'name' => 'string|max:255',
            'active' => 'boolean',
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100', 'prohibits:limit'],
            'page' => ['nullable', 'integer', 'min:1', 'prohibits:limit'],
            'limit' => ['nullable', 'integer', 'min:1', 'prohibits:per_page,page'],
        ];
    }
}
