<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'FooterBlockTranslationResource',
    properties: [
        new OAT\Property(property: 'id', type: 'integer', example: 1),
        new OAT\Property(property: 'locale', type: 'string', example: 'en'),
        new OAT\Property(property: 'title', type: 'string', example: 'Casino Review Criteria'),
        new OAT\Property(property: 'text', type: 'string', example: 'Detailed description of casino review criteria...', nullable: true),
    ]
)]
class FooterBlockTranslationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'locale' => $this->locale,
            'title' => $this->title,
            'text' => $this->text,
        ];
    }
}
