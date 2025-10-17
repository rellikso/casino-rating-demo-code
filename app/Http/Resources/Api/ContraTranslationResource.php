<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

class ContraTranslationResource extends JsonResource
{
    #[OAT\Schema(
        schema: 'ContraTranslationResource',
        properties: [
            new OAT\Property(property: 'id', type: 'integer', example: 1),
            new OAT\Property(property: 'contra_id', type: 'integer', example: 1),
            new OAT\Property(property: 'locale', type: 'string', example: 'en'),
            new OAT\Property(property: 'name', type: 'string', example: 'Slow Payout'),
        ]
    )]
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'contra_id' => $this->contra_id,
            'locale' => $this->locale,
            'name' => $this->name,
        ];
    }
}
