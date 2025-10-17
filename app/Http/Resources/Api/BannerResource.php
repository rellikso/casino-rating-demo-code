<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'BannerResource',
    properties: [
        new OAT\Property(property: 'id', type: 'integer', example: 1),
        new OAT\Property(property: 'position_id', type: 'integer', example: 1),
        new OAT\Property(property: 'casino_id', type: 'integer', example: 1),
        new OAT\Property(property: 'image', type: 'string', example: 'https://casino-rating.local/storage/banners/header-banner-1.jpg'),
        new OAT\Property(property: 'expires_at', type: 'string', format: 'date-time', example: '2025-12-31 23:59:59', nullable: true),
        new OAT\Property(property: 'active', type: 'boolean', example: true),
        // Localized fields (when locale is specified)
        new OAT\Property(property: 'text', type: 'string', example: '<h2>Special Offer!</h2><p>Get 100% bonus on your first deposit!</p>'),
        // Nested translations (when no locale is specified)
        new OAT\Property(property: 'translations', type: 'array', items: new OAT\Items(type: 'object', ref: '#/components/schemas/BannerTranslationResource')),
        // Position relation
        new OAT\Property(property: 'position', type: 'object', ref: '#/components/schemas/BannerPositionResource'),
        // Casino relation
        new OAT\Property(property: 'casino', type: 'object', ref: '#/components/schemas/CasinoResource'),
    ]
)]
class BannerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        $data = [
            'id' => $this->id,
            'position_id' => $this->position_id,
            'casino_id' => $this->casino_id,
            'image' => $this->image ? Storage::disk('public')->url($this->image) : null,
            'expires_at' => $this->expires_at,
            'active' => $this->active,
        ];

        if ($locale) {
            $translation = $this->translations->where('locale', $locale)->first();

            if ($translation) {
                $data['text'] = $translation->text;
            }

            // Add flattened position data when locale is specified
            if ($this->relationLoaded('position')) {
                $data['position'] = new BannerPositionResource($this->position);
            }

            // Add flattened casino data when locale is specified
            if ($this->relationLoaded('casino')) {
                $data['casino'] = (new CasinoResource($this->casino))->additional(['locale' => $locale]);
            }
        } else {
            $data['translations'] = BannerTranslationResource::collection($this->whenLoaded('translations'));

            // Add nested position data when no locale is specified
            if ($this->relationLoaded('position')) {
                $data['position'] = new BannerPositionResource($this->position);
            }

            // Add nested casino data when no locale is specified
            if ($this->relationLoaded('casino')) {
                $data['casino'] = new CasinoResource($this->casino);
            }
        }

        return $data;
    }
}
