<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'FooterBlockResource',
    properties: [
        new OAT\Property(property: 'id', type: 'integer', example: 1),
        new OAT\Property(property: 'footer_block_type_id', type: 'integer', example: 1),
        new OAT\Property(property: 'icon', type: 'string', example: 'https://casino-rating.local/storage/icons/casino-review.png', nullable: true),
        new OAT\Property(property: 'is_block_description', type: 'boolean', example: false),
        new OAT\Property(property: 'sort_order', type: 'integer', example: 0),
        new OAT\Property(property: 'active', type: 'boolean', example: true),
        // Localized fields (when locale is specified)
        new OAT\Property(property: 'title', type: 'string', example: 'Casino Review Criteria'),
        new OAT\Property(property: 'text', type: 'string', example: 'Detailed description of casino review criteria...', nullable: true),
        // Nested translations (when no locale is specified)
        new OAT\Property(property: 'translations', type: 'array', items: new OAT\Items(type: 'object', ref: '#/components/schemas/FooterBlockTranslationResource')),
        // Footer block type relation
        new OAT\Property(property: 'footer_block_type', type: 'object', ref: '#/components/schemas/FooterBlockTypeResource', nullable: true),
    ]
)]
class FooterBlockResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        $data = [
            'id' => $this->id,
            'footer_block_type_id' => $this->footer_block_type_id,
            'icon' => $this->icon ? Storage::disk('public')->url($this->icon) : null,
            'is_block_description' => $this->is_block_description,
            'sort_order' => $this->sort_order,
            'active' => $this->active,
        ];

        if ($locale) {
            $translation = $this->translations->where('locale', $locale)->first();

            if ($translation) {
                $data['title'] = $translation->title;
                $data['text'] = $translation->text;
            }

            // Add flattened footer block type data when locale is specified
            if ($this->relationLoaded('footerBlockType')) {
                if ($this->footerBlockType) {
                    $data['footer_block_type'] = new FooterBlockTypeResource($this->footerBlockType);
                }
            }
        } else {
            $data['translations'] = FooterBlockTranslationResource::collection($this->whenLoaded('translations'));

            // Add nested footer block type data when no locale is specified
            if ($this->relationLoaded('footerBlockType')) {
                $data['footer_block_type'] = new FooterBlockTypeResource($this->footerBlockType);
            }
        }

        return $data;
    }
}
