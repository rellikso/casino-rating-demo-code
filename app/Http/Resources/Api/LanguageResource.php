<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'LanguageResource',
    properties: [
        new OAT\Property(property: 'id', type: 'integer', example: 1),
        new OAT\Property(property: 'iso3', type: 'string', example: 'ENG'),
        new OAT\Property(property: 'casinos', type: 'array', items: new OAT\Items(ref: '#/components/schemas/CasinoResource')),
    ]
)]
class LanguageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'iso3' => $this->iso3,
            'casinos' => CasinoResource::collection($this->whenLoaded('casinos')),
        ];
    }
}
