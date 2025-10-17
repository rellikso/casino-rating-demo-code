<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'SocialLinkResource',
    properties: [
        new OAT\Property(property: 'id', type: 'integer', example: 1),
        new OAT\Property(property: 'logo', type: 'string', example: 'facebook.png', nullable: true),
        new OAT\Property(property: 'title', type: 'string', example: 'Facebook'),
        new OAT\Property(property: 'url', type: 'string', format: 'uri', example: 'https://facebook.com/example'),
        new OAT\Property(property: 'sort_order', type: 'integer', example: 1),
        new OAT\Property(property: 'active', type: 'boolean', example: true),
        new OAT\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2025-09-12T14:53:11.000000Z'),
        new OAT\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2025-09-12T14:53:11.000000Z'),
    ]
)]
class SocialLinkResource extends JsonResource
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
            'logo' => $this->logo ? Storage::disk('public')->url($this->logo) : null,
            'title' => $this->title,
            'url' => $this->url,
            'sort_order' => $this->sort_order,
            'active' => $this->active,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
