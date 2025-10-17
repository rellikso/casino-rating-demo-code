<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OAT;

class CurrencySearchRequest extends FormRequest
{
    #[OAT\Schema(
        schema: 'CurrencySearchRequest',
        properties: [
            new OAT\Property(property: 'name', type: 'string', maxLength: 255),
            new OAT\Property(property: 'iso3', type: 'string', maxLength: 3),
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
            'iso3' => 'string|max:3',
            'active' => 'boolean',
            'page' => 'integer|min:1',
            'per_page' => 'integer|min:1|max:100',
            'limit' => 'integer|min:1',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
