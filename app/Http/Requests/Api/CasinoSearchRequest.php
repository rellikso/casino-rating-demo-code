<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class CasinoSearchRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'url' => ['nullable', 'url', 'max:255'],
            'bonus_title' => ['nullable', 'string', 'max:255'],
            'games_number' => ['nullable', 'string'],
            'min_deposit' => ['nullable', 'numeric', 'min:0'],
            'max_deposit' => ['nullable', 'numeric', 'gte:min_deposit'],
            'min_withdrawal' => ['nullable', 'numeric', 'min:0'],
            'max_withdrawal' => ['nullable', 'numeric', 'gte:min_withdrawal'],
            'wagering' => ['nullable', 'numeric', 'between:0,100'],
            'rating_editors' => ['nullable', 'numeric', 'between:1,5'],
            'rating_speed' => ['nullable', 'numeric', 'between:1,5'],
            'rating_reliability' => ['nullable', 'numeric', 'between:1,5'],
            'owner_id' => ['nullable', 'numeric', 'exists:owners,id'],
            'platform_id' => ['nullable', 'numeric', 'exists:platforms,id'],
            'is_blacklisted' => ['nullable', 'boolean'],
            'for_highrollers' => ['nullable', 'boolean'],
            'mobile_version' => ['nullable', 'boolean'],
            'affiliate_program' => ['nullable', 'boolean'],
            'bookmaker' => ['nullable', 'boolean'],
            'bount_bonuses' => ['nullable', 'boolean'],
            'created_at' => ['nullable', 'string'],

            'providers' => ['nullable', 'array'],
            'providers.*' => ['integer', 'exists:providers,id'],

            'payment_systems' => ['nullable', 'array'],
            'payment_systems.*' => ['integer', 'exists:payment_systems,id'],

            'devices' => ['nullable', 'array'],
            'devices.*' => ['integer', 'exists:devices,id'],

            'games' => ['nullable', 'array'],
            'games.*' => ['integer', 'exists:games,id'],

            'game_types' => ['nullable', 'array'],
            'game_types.*' => ['integer', 'exists:game_types,id'],

            'currencies' => ['nullable', 'array'],
            'currencies.*' => ['integer', 'exists:currencies,id'],

            'pros' => ['nullable', 'array'],
            'pros.*' => ['integer', 'exists:pros,id'],

            'contras' => ['nullable', 'array'],
            'contras.*' => ['integer', 'exists:contras,id'],

            'bonuses' => ['nullable', 'array'],
            'bonuses.*' => ['integer', 'exists:bonuses,id'],

            'bonus_types' => ['nullable', 'array'],
            'bonus_types.*' => ['integer', 'exists:bonus_types,id'],

            'blacklist_reasons' => ['nullable', 'array'],
            'blacklist_reasons.*' => ['integer', 'exists:blacklisting_reasons,id'],

            'similar_casinos' => ['nullable', 'array'],
            'similar_casinos.*' => ['integer', 'exists:casinos,id'],

            'languages' => ['nullable', 'array'],
            'languages.*' => ['integer', 'exists:languages,id'],

            'sort_by' => ['nullable', 'string', 'in:id,name,slug,url,min_deposit,wagering,rating_editors,rating_speed,rating_reliability,payout_min,payout_max,min_withdrawal,max_withdrawal,win_rate,bount_bonuses,games_number,created_at,updated_at'],
            'sort_direction' => ['nullable', 'string', 'in:asc,desc'],

            'per_page' => ['nullable', 'integer', 'min:1', 'max:100', 'prohibits:limit'],
            'page' => ['nullable', 'integer', 'min:1', 'prohibits:limit'],
            'limit' => ['nullable', 'integer', 'min:1', 'prohibits:per_page,page'],
        ];
    }
}
