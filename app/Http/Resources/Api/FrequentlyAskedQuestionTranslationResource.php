<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'FrequentlyAskedQuestionTranslationResource',
    properties: [
        new OAT\Property(property: 'id', type: 'integer', example: 1),
        new OAT\Property(property: 'frequently_asked_question_id', type: 'integer', example: 1),
        new OAT\Property(property: 'locale', type: 'string', example: 'en'),
        new OAT\Property(property: 'question', type: 'string', example: 'What is your refund policy?'),
        new OAT\Property(property: 'answer', type: 'string', example: 'We offer a 30-day money back guarantee...'),
        new OAT\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2025-09-12T06:26:31.000000Z'),
        new OAT\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2025-09-12T06:26:31.000000Z'),
    ]
)]
class FrequentlyAskedQuestionTranslationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'frequently_asked_question_id' => $this->frequently_asked_question_id,
            'locale' => $this->locale,
            'question' => $this->question,
            'answer' => $this->answer,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
