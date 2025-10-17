<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

class BonusTypeTranslationResource extends JsonResource
{
    #[OAT\Schema(
        schema: 'BonusTypeTranslationResource',
        properties: [
            new OAT\Property(property: 'id', type: 'integer', example: 1),
            new OAT\Property(property: 'bonus_type_id', type: 'integer', example: 1),
            new OAT\Property(property: 'locale', type: 'string', example: 'en'),
            new OAT\Property(property: 'name', type: 'string', example: 'Welcome'),
        ]
    )]
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'bonus_type_id' => $this->bonus_type_id,
            'locale' => $this->locale,
            'name' => $this->name,
        ];
    }
}
