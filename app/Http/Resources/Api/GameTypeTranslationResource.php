<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

class GameTypeTranslationResource extends JsonResource
{
    #[OAT\Schema(
        schema: 'GameTypeTranslationResource',
        properties: [
            new OAT\Property(property: 'id', type: 'integer', example: 1),
            new OAT\Property(property: 'game_type_id', type: 'integer', example: 1),
            new OAT\Property(property: 'locale', type: 'string', example: 'en'),
            new OAT\Property(property: 'name', type: 'string', example: 'Slots'),
        ]
    )]
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'game_type_id' => $this->game_type_id,
            'locale' => $this->locale,
            'name' => $this->name,
        ];
    }
}
