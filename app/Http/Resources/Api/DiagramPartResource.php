<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'DiagramPartResource',
    properties: [
        new OAT\Property(property: 'id', type: 'integer', example: 1),
        new OAT\Property(property: 'color', type: 'string', example: '#228734'),
        new OAT\Property(property: 'percent', type: 'integer', example: 20),
        // Localized fields (when locale is specified)
        new OAT\Property(property: 'title', type: 'string', example: 'Security & fairness'),
        // Nested translations (when no locale is specified)
        new OAT\Property(property: 'translations', type: 'array', items: new OAT\Items(type: 'object', ref: '#/components/schemas/DiagramPartTranslationResource')),
    ]
)]
class DiagramPartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        $data = [
            'id' => $this->id,
            'color' => $this->color,
            'percent' => $this->percent,
        ];

        if ($locale) {
            $translation = $this->translations->where('locale', $locale)->first();

            if ($translation) {
                $data['title'] = $translation->title;
            }
        } else {
            $data['translations'] = DiagramPartTranslationResource::collection($this->whenLoaded('translations'));
        }

        return $data;
    }
}
