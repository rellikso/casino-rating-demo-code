<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

class ProTranslationResource extends JsonResource
{
    #[OAT\Schema(
        schema: 'ProTranslationResource',
        properties: [
            new OAT\Property(property: 'id', type: 'integer', example: 1),
            new OAT\Property(property: 'pro_id', type: 'integer', example: 1),
            new OAT\Property(property: 'locale', type: 'string', example: 'en'),
            new OAT\Property(property: 'name', type: 'string', example: 'Fast Payout'),
        ]
    )]
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'pro_id' => $this->pro_id,
            'locale' => $this->locale,
            'name' => $this->name,
        ];
    }
}
