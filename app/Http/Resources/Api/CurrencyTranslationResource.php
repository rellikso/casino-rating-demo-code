<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

class CurrencyTranslationResource extends JsonResource
{
    #[OAT\Schema(
        schema: 'CurrencyTranslationResource',
        properties: [
            new OAT\Property(property: 'id', type: 'integer', example: 1),
            new OAT\Property(property: 'currency_id', type: 'integer', example: 1),
            new OAT\Property(property: 'locale', type: 'string', example: 'en'),
            new OAT\Property(property: 'name', type: 'string', example: 'US Dollar'),
        ]
    )]
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'currency_id' => $this->currency_id,
            'locale' => $this->locale,
            'name' => $this->name,
        ];
    }
}
