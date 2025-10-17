<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

class ProResource extends JsonResource
{
    #[OAT\Schema(
        schema: 'ProResource',
        properties: [
            new OAT\Property(property: 'id', type: 'integer', example: 1),
            new OAT\Property(property: 'code', type: 'string', example: 'fast_payout'),
            new OAT\Property(property: 'sort_order', type: 'integer', example: 1),
            new OAT\Property(property: 'active', type: 'boolean', example: true),
            // Localized fields (when locale is specified)
            new OAT\Property(property: 'name', type: 'string', example: 'Fast Payout'),
            // Nested translations (when no locale is specified)
            new OAT\Property(property: 'translations', type: 'array', items: new OAT\Items(type: 'object', ref: '#/components/schemas/ProTranslationResource')),
        ]
    )]
    public function toArray(Request $request): array
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        $data = [
            'id' => $this->id,
            'code' => $this->code,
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
            $data['translations'] = ProTranslationResource::collection($this->whenLoaded('translations'));
        }

        return $data;
    }
}
