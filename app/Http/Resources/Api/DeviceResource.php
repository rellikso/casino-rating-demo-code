<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'DeviceResource',
    properties: [
        new OAT\Property(property: 'id', type: 'integer', example: 1),
        new OAT\Property(property: 'title', type: 'string', example: 'Desktop'),
        new OAT\Property(property: 'logo', type: 'string', example: 'https://casino-rating.local/storage/devices/logo.png'),
        new OAT\Property(property: 'casinos', type: 'array', items: new OAT\Items(ref: '#/components/schemas/CasinoResource')),
    ]
)]
class DeviceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        return [
            'id' => $this->id,
            'title' => $this->title,
            'logo' => $this->logo ? Storage::disk('public')->url($this->logo) : null,
            'casinos' => CasinoResource::collection($this->whenLoaded('casinos')),
        ];
    }
}
