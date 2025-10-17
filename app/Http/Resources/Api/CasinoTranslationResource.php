<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'CasinoTranslationResource',
    properties: [
        new OAT\Property(property: 'locale', type: 'string', example: 'en'),
        new OAT\Property(property: 'about', type: 'string', example: 'About the casino...'),
        new OAT\Property(property: 'payments', type: 'string', example: 'Payment information...'),
        new OAT\Property(property: 'withdrawals', type: 'string', example: 'Withdrawal information...'),
        new OAT\Property(property: 'bonuses', type: 'string', example: 'Bonus information...'),
        new OAT\Property(property: 'bonus_title', type: 'string', example: 'Best Bonus'),
        new OAT\Property(property: 'games', type: 'string', example: 'Game information...'),
        new OAT\Property(property: 'customer_support', type: 'string', example: 'Customer support information...'),
    ]
)]
class CasinoTranslationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'locale' => $this->locale,
            'about' => $this->about,
            'payments' => $this->payments,
            'withdrawals' => $this->withdrawals,
            'bonuses' => $this->bonuses,
            'bonus_title' => $this->bonus_title,
            'games' => $this->games,
            'customer_support' => $this->customer_support,
        ];
    }
}
