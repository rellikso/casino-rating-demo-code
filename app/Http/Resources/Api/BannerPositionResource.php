<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'BannerPositionResource',
    properties: [
        new OAT\Property(property: 'id', type: 'integer', example: 1),
        new OAT\Property(property: 'slug', type: 'string', example: 'header'),
        // Localized fields (when locale is specified)
        new OAT\Property(property: 'name', type: 'string', example: 'Header'),
        // Nested translations (when no locale is specified)
        new OAT\Property(property: 'translations', type: 'array', items: new OAT\Items(type: 'object', ref: '#/components/schemas/BannerPositionTranslationResource')),
    ]
)]
class BannerPositionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        $data = [
            'id' => $this->id,
            'slug' => $this->slug,
        ];

        if ($locale) {
            $translation = $this->translations->where('locale', $locale)->first();

            if ($translation) {
                $data['name'] = $translation->name;
            }
        } else {
            $data['translations'] = BannerPositionTranslationResource::collection($this->whenLoaded('translations'));
        }

        return $data;
    }
}
