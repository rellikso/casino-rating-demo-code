<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

class GameTypeResource extends JsonResource
{
    #[OAT\Schema(
        schema: 'GameTypeResource',
        properties: [
            new OAT\Property(property: 'id', type: 'integer', example: 1),
            new OAT\Property(property: 'system_name', type: 'string', example: 'slots'),
            new OAT\Property(property: 'sort_order', type: 'integer', example: 1),
            new OAT\Property(property: 'active', type: 'boolean', example: true),
            // Localized fields (when locale is specified)
            new OAT\Property(property: 'name', type: 'string', example: 'Slots'),
            // Nested translations (when no locale is specified)
            new OAT\Property(property: 'translations', type: 'array', items: new OAT\Items(type: 'object', ref: '#/components/schemas/GameTypeTranslationResource')),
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
        ];

        if ($locale) {
            $translation = $this->translations->where('locale', $locale)->first();

            if ($translation) {
                $data = array_merge($data, [
                    'name' => $translation->name,
                ]);
            }
        } else {
            $data['translations'] = GameTypeTranslationResource::collection($this->whenLoaded('translations'));
        }

        return $data;
    }
}
