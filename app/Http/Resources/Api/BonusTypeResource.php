<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OAT;

class BonusTypeResource extends JsonResource
{
    #[OAT\Schema(
        schema: 'BonusTypeResource',
        properties: [
            new OAT\Property(property: 'id', type: 'integer', example: 1),
            new OAT\Property(property: 'system_name', type: 'string', example: 'welcome-bonus'),
            new OAT\Property(property: 'sort_order', type: 'integer', example: 1),
            new OAT\Property(property: 'active', type: 'boolean', example: true),
            new OAT\Property(property: 'icon', type: 'string', example: 'https://casino-rating.local/storage/icons/bonus-type.png'),
            // Localized fields (when locale is specified)
            new OAT\Property(property: 'name', type: 'string', example: 'Welcome'),
            // Nested translations (when no locale is specified)
            new OAT\Property(property: 'translations', type: 'array', items: new OAT\Items(type: 'object', ref: '#/components/schemas/BonusTypeTranslationResource')),
        ]
    )]
    public function toArray(Request $request): array
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        $data = [
            'id' => $this->id,
            'system_name' => $this->system_name,
            'sort_order' => $this->sort_order,
            'active' => $this->active,
            'icon' => $this->icon ? Storage::disk('public')->url($this->icon) : null,
        ];

        if ($locale) {
            $translation = $this->translations->where('locale', $locale)->first();

            if ($translation) {
                $data = array_merge($data, [
                    'name' => $translation->name,
                ]);
            }
        } else {
            $data['translations'] = BonusTypeTranslationResource::collection($this->whenLoaded('translations'));
        }

        return $data;
    }
}
