<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

class OwnerResource extends JsonResource
{
    #[OAT\Schema(
        schema: 'OwnerResource',
        properties: [
            new OAT\Property(property: 'id', type: 'integer', example: 1),
            new OAT\Property(property: 'name', type: 'string', example: 'Company Name'),
            new OAT\Property(property: 'sort_order', type: 'integer', example: 1),
            new OAT\Property(property: 'active', type: 'boolean', example: true),
        ]
    )]
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'sort_order' => $this->sort_order,
            'active' => $this->active,
        ];
    }
}
