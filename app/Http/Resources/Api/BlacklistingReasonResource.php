<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'BlacklistingReasonResource',
    properties: [
        new OAT\Property(property: 'id', type: 'integer', example: 1),
        // Localized fields (when locale is specified)
        new OAT\Property(property: 'title', type: 'string', example: 'Fraudulent activities detected'),
        // Nested translations (when no locale is specified)
        new OAT\Property(property: 'translations', type: 'array', items: new OAT\Items(type: 'object', ref: '#/components/schemas/BlacklistingReasonTranslationResource')),
        // Casinos relation
        new OAT\Property(property: 'casinos', type: 'array', items: new OAT\Items(type: 'object', ref: '#/components/schemas/CasinoResource')),
    ]
)]
class BlacklistingReasonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        $data = [
            'id' => $this->id,
        ];

        if ($locale) {
            $translation = $this->translations->where('locale', $locale)->first();

            if ($translation) {
                $data['title'] = $translation->title;
            }

            // Add flattened casinos data when locale is specified
            if ($this->relationLoaded('casinos')) {
                // Ensure casinos relation is loaded and is a collection
                if ($this->casinos instanceof \Illuminate\Database\Eloquent\Collection) {
                    $data['casinos'] = CasinoResource::collection($this->casinos)->additional(['locale' => $locale]);
                } elseif ($this->casinos) {
                    // If it's a single model instance (though unlikely for a belongsToMany), wrap it
                    $data['casinos'] = new CasinoResource($this->casinos);
                }
            }
        } else {
            $data['translations'] = BlacklistingReasonTranslationResource::collection($this->whenLoaded('translations'));

            // Add nested casinos data when no locale is specified
            if ($this->relationLoaded('casinos')) {
                $data['casinos'] = CasinoResource::collection($this->casinos);
            }
        }

        return $data;
    }
}
