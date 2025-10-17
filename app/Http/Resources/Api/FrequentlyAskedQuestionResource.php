<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'FrequentlyAskedQuestionResource',
    properties: [
        new OAT\Property(property: 'id', type: 'integer', example: 1),
        new OAT\Property(property: 'sort_order', type: 'integer', example: 0),
        new OAT\Property(property: 'active', type: 'boolean', example: true),
        // Localized fields (when locale is specified)
        new OAT\Property(property: 'question', type: 'string', example: 'What is your refund policy?'),
        new OAT\Property(property: 'answer', type: 'string', example: 'We offer a 30-day money back guarantee...', nullable: true),
        // Nested translations (when no locale is specified)
        new OAT\Property(property: 'translations', type: 'array', items: new OAT\Items(type: 'object', ref: '#/components/schemas/FrequentlyAskedQuestionTranslationResource')),
        new OAT\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2025-09-12T06:26:31.000000Z'),
        new OAT\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2025-09-12T06:26:31.000000Z'),
    ]
)]
class FrequentlyAskedQuestionResource extends JsonResource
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
            'sort_order' => $this->sort_order,
            'active' => $this->active,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];

        if ($locale) {
            $translation = $this->translations->where('locale', $locale)->first();

            if ($translation) {
                $data['question'] = $translation->question;
                $data['answer'] = $translation->answer;
            }
        } else {
            $data['translations'] = FrequentlyAskedQuestionTranslationResource::collection($this->whenLoaded('translations'));
        }

        return $data;
    }
}
