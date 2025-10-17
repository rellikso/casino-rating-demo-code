<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    properties: [
        new OAT\Property(property: 'title', type: 'string', description: 'Title to search pages by'),
        new OAT\Property(property: 'page', type: 'integer', description: 'Page number for pagination'),
        new OAT\Property(property: 'per_page', type: 'integer', description: 'Number of items per page'),
        new OAT\Property(property: 'limit', type: 'integer', description: 'Limit number of items returned'),
    ]
)]
class PageSearchRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100', 'prohibits:limit'],
            'page' => ['nullable', 'integer', 'min:1', 'prohibits:limit'],
            'limit' => ['nullable', 'integer', 'min:1', 'prohibits:per_page,page'],
        ];
    }
}
