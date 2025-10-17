<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'PaymentSystemResource',
    properties: [
        new OAT\Property(property: 'id', type: 'integer', example: 1),
        new OAT\Property(property: 'logo', type: 'string', example: 'https://casino-rating.local/storage/visa.png'),
        new OAT\Property(property: 'title', type: 'string', example: 'Visa'),
    ]
)]
class PaymentSystemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'logo' => $this->logo ? Storage::disk('public')->url($this->logo) : null,
            'title' => $this->title,
        ];
    }
}
