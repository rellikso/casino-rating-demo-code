<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OAT;

class BonusResource extends JsonResource
{
    #[OAT\Schema(
        schema: 'BonusResource',
        properties: [
            new OAT\Property(property: 'id', type: 'integer', example: 1),
            new OAT\Property(property: 'promocode', type: 'string', example: 'GT45VYHT6'),
            new OAT\Property(property: 'casino_id', type: 'integer', example: 1),
            new OAT\Property(property: 'max_amount', type: 'number', format: 'float', example: 1000.00),
            new OAT\Property(property: 'wagering', type: 'number', format: 'float', example: 30.00),
            new OAT\Property(property: 'freespins', type: 'integer', example: 50),
            new OAT\Property(property: 'in_stories_presence', type: 'boolean', example: true),
            new OAT\Property(property: 'story_image', type: 'string', format: 'url', example: 'https://casino-rating.local/storage/story.jpg'),
            new OAT\Property(property: 'likes_count', type: 'integer', example: 100),
            new OAT\Property(property: 'expires_at', type: 'string', format: 'date-time', example: '2025-12-31 23:59:59', nullable: true),
            // Localized fields (when locale is specified)
            new OAT\Property(property: 'title', type: 'string', example: 'Welcome Bonus'),
            new OAT\Property(property: 'description', type: 'string', example: 'Get 100% up to $200'),
            new OAT\Property(property: 'slug', type: 'string', example: 'welcome-bonus'),
            // Nested translations (when no locale is specified)
            new OAT\Property(property: 'translations', type: 'array', items: new OAT\Items(type: 'object', ref: '#/components/schemas/BonusTranslationResource')),
            // Casino relation
            new OAT\Property(property: 'casino', type: 'array', items: new OAT\Items(type: 'object', ref: '#/components/schemas/CasinoResource')),
            // Bonus type relation
            new OAT\Property(property: 'bonus_type', type: 'array', items: new OAT\Items(type: 'object', ref: '#/components/schemas/BonusTypeResource')),
            new OAT\Property(property: 'bonus_badge', type: 'array', items: new OAT\Items(type: 'object', ref: '#/components/schemas/BonusBadgeResource')),
        ]
    )]
    public function toArray(Request $request): array
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        $data = [
            'id' => $this->id,
            'promocode' => $this->promocode,
            'casino_id' => $this->casino_id,
            'max_amount' => $this->max_amount,
            'wagering' => $this->wagering,
            'freespins' => $this->freespins,
            'in_stories_presence' => $this->in_stories_presence,
            'story_image' => $this->story_image ? Storage::disk('public')->url($this->story_image) : null,
            'likes_count' => $this->likes_count,
            'expires_at' => $this->expires_at,
        ];

        if ($locale) {
            $translation = $this->translations->where('locale', $locale)->first();

            if ($translation) {
                $data = array_merge($data, [
                    'title' => $translation->title,
                    'description' => $translation->description,
                    'slug' => $translation->slug,
                ]);
            }

            // Add flattened casino data when locale is specified
            if ($this->relationLoaded('casino') && $this->casino) {
                $data['casino'] = (new CasinoResource($this->casino))->additional(['locale' => $locale]);
            }

            // Add flattened bonus type data when locale is specified
            if ($this->relationLoaded('bonusType') && $this->bonusType) {
                $data['bonus_type'] = (new BonusTypeResource($this->bonusType))->additional(['locale' => $locale]);
            }

            // Add flattened bonus badge data when locale is specified
            if ($this->relationLoaded('bonusBadges') && $this->bonusBadges) {
                $data['bonus_badge'] = (new BonusBadgeResource($this->bonusBadges))->additional(['locale' => $locale]);
            }
        } else {
            $data['translations'] = BonusTranslationResource::collection($this->whenLoaded('translations'));

            // Add nested casino data when no locale is specified
            if ($this->relationLoaded('casino') && $this->casino) {
                $data['casino'] = new CasinoResource($this->casino);
            }

            // Add flattened bonus type data when locale is specified
            if ($this->relationLoaded('bonusType') && $this->bonusType) {
                $data['bonus_type'] = (new BonusTypeResource($this->bonusType));
            }

            // Add flattened bonus badge data when locale is specified
            if ($this->relationLoaded('bonusBadges') && $this->bonusBadges) {
                $data['bonus_badge'] = (new BonusBadgeResource($this->bonusBadges));
            }
        }

        return $data;
    }
}
