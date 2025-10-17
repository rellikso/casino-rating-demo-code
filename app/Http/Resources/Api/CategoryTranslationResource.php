<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'CategoryTranslationResource',
    properties: [
        new OAT\Property(property: 'locale', type: 'string', example: 'en'),
        new OAT\Property(property: 'name', type: 'string', example: 'Popular Casinos'),
        new OAT\Property(property: 'slug', type: 'string', example: 'popular-casinos'),
    ]
)]
class CategoryTranslationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'locale' => $this->locale,
            'name' => $this->dynamic_name,
            'slug' => $this->dynamic_slug,
        ];
    }
}
