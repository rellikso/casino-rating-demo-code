<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'BonusBadgeResource',
    properties: [
        new OAT\Property(property: 'id', type: 'integer', example: 1),
        new OAT\Property(property: 'active', type: 'boolean', example: true),
        new OAT\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2025-09-18T10:00:00.000000Z'),
        new OAT\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2025-09-18T10:00:00.000000Z'),
        new OAT\Property(property: 'translations', type: 'array', items: new OAT\Items(ref: '#/components/schemas/BonusBadgeTranslationResource'), nullable: true),
        new OAT\Property(property: 'title', type: 'string', example: 'Top Bonus', nullable: true),
        // Bonus relation
        new OAT\Property(property: 'bonuses', type: 'object', ref: '#/components/schemas/BonusResource'),
    ]
)]
class BonusBadgeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        $data = [
            'id' => $this->id,
            'active' => $this->active,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];

        if ($locale) {
            $translation = $this->translations->where('locale', $locale)->first();

            if ($translation) {
                $data = array_merge($data, [
                    'title' => $translation->title,
                ]);
            }

            // Add flattened bonus data when locale is specified
            if ($this->relationLoaded('bonuses') && $this->bonuses->isNotEmpty()) {
                $data['bonuses'] = BonusResource::collection($this->bonuses)->additional(['locale' => $locale]);
            }
        } else {
            $data['translations'] = BonusBadgeTranslationResource::collection($this->whenLoaded('translations'));

            // Add nested bonus data when no locale is specified
            if ($this->relationLoaded('bonuses') && $this->bonuses->isNotEmpty()) {
                $data['bonuses'] = BonusResource::collection($this->bonuses);
            }
        }

        return $data;
    }
}
