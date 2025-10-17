<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'BannerTranslationResource',
    properties: [
        new OAT\Property(property: 'id', type: 'integer', example: 1),
        new OAT\Property(property: 'banner_id', type: 'integer', example: 1),
        new OAT\Property(property: 'locale', type: 'string', example: 'en'),
        new OAT\Property(property: 'text', type: 'string', example: '<h2>Special Offer!</h2><p>Get 100% bonus on your first deposit!</p>'),
    ]
)]
class BannerTranslationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'banner_id' => $this->banner_id,
            'locale' => $this->locale,
            'text' => $this->text,
        ];
    }
}
