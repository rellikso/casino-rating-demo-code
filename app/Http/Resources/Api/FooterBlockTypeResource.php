<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'FooterBlockTypeResource',
    properties: [
        new OAT\Property(property: 'id', type: 'integer', example: 1),
        new OAT\Property(property: 'system_name', type: 'string', example: 'casino-review-criteria'),
        // Localized fields (when locale is specified)
        new OAT\Property(property: 'title', type: 'string', example: 'Footer section'),
        // Nested translations (when no locale is specified)
        new OAT\Property(property: 'translations', type: 'array', items: new OAT\Items(type: 'object', ref: '#/components/schemas/FooterBlockTypeTranslationResource')),
    ]
)]
class FooterBlockTypeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        $data = [
            'id' => $this->id,
            'system_name' => $this->system_name,
        ];

        if ($locale) {
            $translation = $this->translations->where('locale', $locale)->first();

            if ($translation) {
                $data['title'] = $translation->title;
            }
        } else {
            $data['translations'] = FooterBlockTypeTranslationResource::collection($this->whenLoaded('translations'));
        }

        return $data;
    }
}
