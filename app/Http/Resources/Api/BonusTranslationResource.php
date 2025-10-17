<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'BonusTranslationResource',
    properties: [
        new OAT\Property(property: 'id', type: 'integer', example: 1),
        new OAT\Property(property: 'locale', type: 'string', example: 'en'),
        new OAT\Property(property: 'title', type: 'string', example: 'Welcome Bonus'),
        new OAT\Property(property: 'description', type: 'string', example: '100% up to $200'),
        new OAT\Property(property: 'slug', type: 'string', example: 'welcome-bonus'),
    ]
)]
class BonusTranslationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'locale' => $this->locale,
            'title' => $this->title,
            'description' => $this->description,
            'slug' => $this->slug,
        ];
    }
}
