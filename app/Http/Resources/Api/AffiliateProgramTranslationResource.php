<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'AffiliateProgramTranslationResource',
    properties: [
        new OAT\Property(property: 'id', type: 'integer', example: 1),
        new OAT\Property(property: 'locale', type: 'string', example: 'en'),
        new OAT\Property(property: 'name', type: 'string', example: 'HexAffiliates'),
        new OAT\Property(property: 'about_description', type: 'string', example: 'About the affiliate program...'),
        new OAT\Property(property: 'commission_description', type: 'string', example: 'Commission description...'),
        new OAT\Property(property: 'tools_description', type: 'string', example: 'Tools description...'),
        new OAT\Property(property: 'referral_description', type: 'string', example: 'Referral description...'),
        new OAT\Property(property: 'payouts_description', type: 'string', example: 'Payouts description...'),
    ]
)]
class AffiliateProgramTranslationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'locale' => $this->locale,
            'name' => $this->name,
            'about_description' => $this->about_description,
            'commission_description' => $this->commission_description,
            'tools_description' => $this->tools_description,
            'referral_description' => $this->referral_description,
            'payouts_description' => $this->payouts_description,
        ];
    }
}
