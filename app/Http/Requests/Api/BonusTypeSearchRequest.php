<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OAT;

class BonusTypeSearchRequest extends FormRequest
{
    #[OAT\Schema(
        schema: 'BonusTypeSearchRequest',
        properties: [
            new OAT\Property(property: 'name', type: 'string', maxLength: 255),
            new OAT\Property(property: 'system_name', type: 'string'),
            new OAT\Property(property: 'page', type: 'integer', minimum: 1),
            new OAT\Property(property: 'per_page', type: 'integer', minimum: 1, maximum: 100),
            new OAT\Property(property: 'limit', type: 'integer', minimum: 1),
        ]
    )]
    public function rules(): array
    {
        return [
            'name' => 'string|max:255',
            'system_name' => 'string',
            'page' => 'integer|min:1',
            'per_page' => 'integer|min:1|max:100',
            'limit' => 'integer|min:1',
        ];
    }
}
