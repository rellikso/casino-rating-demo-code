<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AffiliateProgram extends Model
{
    protected $fillable = [
        'casino_id', 'logo', 'negative_balance', 'rating_overall',
        'rating_reliability', 'rating_profitability', 'rating_support', 'rating_promotional_tools',
        'year_of_creation', 'promo_materials', 'lead_generation_tracking',
        'deps_stat', 'min_withdrawal',
    ];

    public function casino(): BelongsTo
    {
        return $this->belongsTo(Casino::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(AffiliateProgramTranslation::class);
    }

    public function translation($locale = null): HasOne
    {
        $locale = $locale ?: app()->getLocale();

        return $this->hasOne(AffiliateProgramTranslation::class)->where('locale', $locale);
    }

    public function paymentSystems(): BelongsToMany
    {
        return $this->belongsToMany(PaymentSystem::class, 'affiliate_program_payment_system');
    }

    public function getTranslatedNameAttribute()
    {
        return $this->translation()?->name;
    }
}
