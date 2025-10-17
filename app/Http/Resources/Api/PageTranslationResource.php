<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'PageTranslationResource',
    properties: [
        new OAT\Property(property: 'locale', type: 'string', example: 'en'),
        new OAT\Property(property: 'title', type: 'string', example: 'About Us'),
        new OAT\Property(property: 'slug', type: 'string', example: 'about-us'),
        new OAT\Property(property: 'content', type: 'string', example: 'Lorem ipsum dolor sit amet...'),
    ]
)]
class PageTranslationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'locale' => $this->locale,
            'title' => $this->title,
            'slug' => $this->slug,
            'content' => $this->content,
        ];
    }
}
