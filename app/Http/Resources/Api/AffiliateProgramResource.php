<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'AffiliateProgramResource',
    properties: [
        new OAT\Property(property: 'id', type: 'integer', example: 1),
        new OAT\Property(property: 'casino_id', type: 'integer', example: 1),
        new OAT\Property(property: 'logo', type: 'string', example: 'https://casino-rating.local/storage/logo.png'),
        new OAT\Property(property: 'negative_balance', type: 'boolean', example: false),
        new OAT\Property(property: 'rating_overall', type: 'number', format: 'float', example: 4.8),
        new OAT\Property(property: 'rating_reliability', type: 'number', format: 'float', example: 4.8),
        new OAT\Property(property: 'rating_profitability', type: 'number', format: 'float', example: 4.8),
        new OAT\Property(property: 'rating_support', type: 'number', format: 'float', example: 4.9),
        new OAT\Property(property: 'rating_promotional_tools', type: 'number', format: 'float', example: 4.9),
        new OAT\Property(property: 'year_of_creation', type: 'integer', example: 2016),
        new OAT\Property(property: 'promo_materials', type: 'boolean', example: true),
        new OAT\Property(property: 'lead_generation_tracking', type: 'boolean', example: true),
        new OAT\Property(property: 'deps_stat', type: 'boolean', example: true),
        new OAT\Property(property: 'min_withdrawal', type: 'integer', example: 1000),
        // Localized fields (when locale is specified)
        new OAT\Property(property: 'name', type: 'string', example: 'Affiliate Program Name'),
        new OAT\Property(property: 'payment_term', type: 'string', example: '30 days'),
        new OAT\Property(property: 'reporting_period', type: 'string', example: '30 days'),
        new OAT\Property(property: 'hold', type: 'string', example: '15 days'),
        new OAT\Property(property: 'about_description', type: 'string', example: 'About this program...'),
        new OAT\Property(property: 'commission_description', type: 'string', example: 'Commission details...'),
        new OAT\Property(property: 'tools_description', type: 'string', example: 'Tools provided...'),
        new OAT\Property(property: 'referral_description', type: 'string', example: 'Referral terms...'),
        new OAT\Property(property: 'payouts_description', type: 'string', example: 'Payout information...'),
        // Nested translations (when no locale is specified)
        new OAT\Property(property: 'translations', type: 'array', items: new OAT\Items(type: 'object', ref: '#/components/schemas/AffiliateProgramTranslationResource')),
        // Payment systems relation
        new OAT\Property(property: 'paymentSystems', type: 'array', items: new OAT\Items(type: 'object', ref: '#/components/schemas/PaymentSystemResource')),
        // Casino relation
        new OAT\Property(property: 'casino', type: 'object', ref: '#/components/schemas/CasinoResource'),
    ]
)]
class AffiliateProgramResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        $data = [
            'id' => $this->id,
            'casino_id' => $this->casino_id,
            'logo' => $this->logo ? Storage::disk('public')->url($this->logo) : null,
            'negative_balance' => $this->negative_balance,
            'rating_overall' => $this->rating_overall,
            'rating_reliability' => $this->rating_reliability,
            'rating_profitability' => $this->rating_profitability,
            'rating_support' => $this->rating_support,
            'rating_promotional_tools' => $this->rating_promotional_tools,
            'year_of_creation' => $this->year_of_creation,
            'promo_materials' => $this->promo_materials,
            'lead_generation_tracking' => $this->lead_generation_tracking,
            'deps_stat' => $this->deps_stat,
            'min_withdrawal' => $this->min_withdrawal,
        ];

        if ($locale) {
            $translation = $this->translations->where('locale', $locale)->first();

            if ($translation) {
                $data = array_merge($data, [
                    'name' => $translation->name,
                    'payment_term' => $translation->payment_term,
                    'reporting_period' => $translation->reporting_period,
                    'hold' => $translation->hold,
                    'about_description' => $translation->about_description,
                    'commission_description' => $translation->commission_description,
                    'tools_description' => $translation->tools_description,
                    'referral_description' => $translation->referral_description,
                    'payouts_description' => $translation->payouts_description,
                ]);
            }

            // Add flattened casino data when locale is specified
            if ($this->relationLoaded('casino') && $this->casino) {
                $data['casino'] = (new CasinoResource($this->casino))->additional(['locale' => $locale]);
            }
        } else {
            $data['translations'] = AffiliateProgramTranslationResource::collection($this->whenLoaded('translations'));

            // Add nested casino data when no locale is specified
            if ($this->relationLoaded('casino') && $this->casino) {
                $data['casino'] = new CasinoResource($this->casino);
            }
        }

        $data['paymentSystems'] = PaymentSystemResource::collection($this->whenLoaded('paymentSystems'));

        return $data;
    }
}
