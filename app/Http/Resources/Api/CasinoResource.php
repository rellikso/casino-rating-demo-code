<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'CasinoResource',
    properties: [
        new OAT\Property(property: 'id', type: 'integer', example: 1),
        new OAT\Property(property: 'name', type: 'string', example: 'Casino Name'),
        new OAT\Property(property: 'slug', type: 'string', example: 'casino-name'),
        new OAT\Property(property: 'url', type: 'string', example: 'https://casino.com'),
        new OAT\Property(property: 'logo', type: 'string', example: 'https://casino-rating.local/storage/logo.png'),
        new OAT\Property(property: 'photo', type: 'string', example: 'https://casino-rating.local/storage/photo.jpg'),
        new OAT\Property(property: 'icon', type: 'string', example: 'https://casino-rating.local/storage/icon.png'),
        new OAT\Property(property: 'min_deposit', type: 'number', format: 'float', example: 10.00),
        new OAT\Property(property: 'wagering', type: 'integer', example: 40),
        new OAT\Property(property: 'rating_editors', type: 'number', format: 'float', example: 4.5),
        new OAT\Property(property: 'rating_speed', type: 'number', format: 'float', example: 4.2),
        new OAT\Property(property: 'rating_reliability', type: 'number', format: 'float', example: 4.8),
        new OAT\Property(property: 'payout_min', type: 'number', format: 'float', example: 20.00),
        new OAT\Property(property: 'payout_max', type: 'number', format: 'float', example: 5000.00),
        new OAT\Property(property: 'min_withdrawal', type: 'number', format: 'float', example: 20.00),
        new OAT\Property(property: 'max_withdrawal', type: 'number', format: 'float', example: 10000.00),
        new OAT\Property(property: 'win_rate', type: 'number', format: 'float', example: 97.5),
        new OAT\Property(property: 'games_number', type: 'string', example: '1000+'),
        new OAT\Property(property: 'is_blacklisted', type: 'boolean', example: false),
        new OAT\Property(property: 'for_highrollers', type: 'boolean', example: false),
        new OAT\Property(property: 'mobile_version', type: 'boolean', example: false),
        new OAT\Property(property: 'affiliate_program', type: 'boolean', example: false),
        new OAT\Property(property: 'bookmaker', type: 'boolean', example: false),
        new OAT\Property(property: 'bount_bonuses', type: 'boolean', example: false),
        new OAT\Property(property: 'shadow_color', type: 'string', example: '#FF0000'),
        new OAT\Property(property: 'translations', type: 'array', items: new OAT\Items(ref: '#/components/schemas/CasinoTranslationResource'), nullable: true),
        new OAT\Property(property: 'description_about', type: 'string', example: 'About the casino...', nullable: true),
        new OAT\Property(property: 'description_payments', type: 'string', example: 'Payment information...', nullable: true),
        new OAT\Property(property: 'description_withdrawals', type: 'string', example: 'Withdrawal information...', nullable: true),
        new OAT\Property(property: 'description_bonuses', type: 'string', example: 'Bonus information...', nullable: true),
        new OAT\Property(property: 'description_games', type: 'string', example: 'Game information...', nullable: true),
        new OAT\Property(property: 'description_customer_support', type: 'string', example: 'Customer support information...', nullable: true),
        new OAT\Property(property: 'providers', type: 'array', items: new OAT\Items(ref: '#/components/schemas/ProviderResource')),
        new OAT\Property(property: 'paymentSystems', type: 'array', items: new OAT\Items(ref: '#/components/schemas/PaymentSystemResource')),
        new OAT\Property(property: 'devices', type: 'array', items: new OAT\Items(ref: '#/components/schemas/DeviceResource')),
        new OAT\Property(property: 'games', type: 'array', items: new OAT\Items(ref: '#/components/schemas/GameResource')),
        new OAT\Property(property: 'bonuses', type: 'array', items: new OAT\Items(ref: '#/components/schemas/BonusResource')),
        new OAT\Property(property: 'blacklistReasons', type: 'array', items: new OAT\Items(ref: '#/components/schemas/BlacklistingReasonResource')),
        new OAT\Property(property: 'affiliatePrograms', type: 'array', items: new OAT\Items(ref: '#/components/schemas/AffiliateProgramResource')),
        new OAT\Property(property: 'badges', type: 'array', items: new OAT\Items(ref: '#/components/schemas/BadgeResource')),
        new OAT\Property(property: 'currencies', type: 'array', items: new OAT\Items(ref: '#/components/schemas/CurrencyResource')),
        new OAT\Property(property: 'pros', type: 'array', items: new OAT\Items(ref: '#/components/schemas/ProResource')),
        new OAT\Property(property: 'contras', type: 'array', items: new OAT\Items(ref: '#/components/schemas/ContraResource')),
        new OAT\Property(property: 'languages', type: 'array', items: new OAT\Items(ref: '#/components/schemas/LanguageResource')),
        new OAT\Property(property: 'similarCasinos', type: 'array', items: new OAT\Items(ref: '#/components/schemas/CasinoResource')),
        new OAT\Property(property: 'owner', type: 'object', ref: '#/components/schemas/OwnerResource'),
        new OAT\Property(property: 'platform', type: 'object', ref: '#/components/schemas/PlatformResource'),
    ]
)]
class CasinoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'url' => $this->url,
            'logo' => $this->logo ? Storage::disk('public')->url($this->logo) : null,
            'photo' => $this->photo ? Storage::disk('public')->url($this->photo) : null,
            'icon' => $this->icon ? Storage::disk('public')->url($this->icon) : null,
            'min_deposit' => $this->min_deposit,
            'wagering' => $this->wagering,
            'rating_editors' => $this->rating_editors,
            'rating_speed' => $this->rating_speed,
            'rating_reliability' => $this->rating_reliability,
            'payout_min' => $this->payout_min,
            'payout_max' => $this->payout_max,
            'min_withdrawal' => $this->min_withdrawal,
            'max_withdrawal' => $this->max_withdrawal,
            'win_rate' => $this->win_rate,
            'games_number' => $this->games_number,
            'is_blacklisted' => $this->is_blacklisted,
            'for_highrollers' => $this->for_highrollers,
            'mobile_version' => $this->mobile_version,
            'affiliate_program' => $this->affiliate_program,
            'bookmaker' => $this->bookmaker,
            'bount_bonuses' => $this->bount_bonuses,
            'shadow_color' => $this->shadow_color,
        ];

        if ($locale) {
            $translation = $this->translations->where('locale', $locale)->first();

            if ($translation) {
                $data = array_merge($data, [
                    'description_about' => $translation->about,
                    'description_payments' => $translation->payments,
                    'description_withdrawals' => $translation->withdrawals,
                    'description_bonuses' => $translation->bonuses,
                    'description_games' => $translation->games,
                    'description_customer_support' => $translation->customer_support,
                    'bonus_title' => $translation->bonus_title,
                ]);
            }
        } else {
            $data['translations'] = CasinoTranslationResource::collection($this->whenLoaded('translations'));
        }

        $data['providers'] = ProviderResource::collection($this->whenLoaded('providers'));
        $data['paymentSystems'] = PaymentSystemResource::collection($this->whenLoaded('paymentSystems'));
        $data['devices'] = DeviceResource::collection($this->whenLoaded('devices'));
        $data['games'] = GameResource::collection($this->whenLoaded('games'));
        $data['bonuses'] = BonusResource::collection($this->whenLoaded('bonuses'));
        $data['blacklistReasons'] = BlacklistingReasonResource::collection($this->whenLoaded('blacklistReasons'));
        $data['affiliatePrograms'] = AffiliateProgramResource::collection($this->whenLoaded('affiliatePrograms'));
        $data['badges'] = BadgeResource::collection($this->whenLoaded('badges'));
        $data['currencies'] = CurrencyResource::collection($this->whenLoaded('currencies'));
        $data['pros'] = ProResource::collection($this->whenLoaded('pros'));
        $data['contras'] = ContraResource::collection($this->whenLoaded('contras'));
        $data['languages'] = LanguageResource::collection($this->whenLoaded('languages'));
        $data['similarCasinos'] = CasinoResource::collection($this->whenLoaded('similarCasinos'));
        $data['owner'] = new OwnerResource($this->whenLoaded('owner'));
        $data['platform'] = new PlatformResource($this->whenLoaded('platform'));

        return $data;
    }
}
