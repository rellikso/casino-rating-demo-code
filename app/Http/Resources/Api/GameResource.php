<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'GameResource',
    properties: [
        new OAT\Property(property: 'id', type: 'integer', example: 1),
        new OAT\Property(property: 'logo', type: 'string', example: 'https://casino-rating.local/storage/blackjack.png'),
        new OAT\Property(property: 'title', type: 'string', example: 'Blackjack'),
        new OAT\Property(property: 'game_type', type: 'array', items: new OAT\Items(ref: '#/components/schemas/GameTypeResource')),
    ]
)]
class GameResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        $data = [
            'id' => $this->id,
            'logo' => $this->logo ? Storage::disk('public')->url($this->logo) : null,
            'title' => $this->title,
        ];

        if ($this->relationLoaded('gameType') && $this->gameType) {
            $data['game_type'] = (new GameTypeResource($this->gameType))->additional(['locale' => $locale]);
        }

        return $data;
    }
}
