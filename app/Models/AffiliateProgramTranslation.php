<?php

namespace App\Models;

use App\Observers\AffiliateProgramTranslationObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ObservedBy(AffiliateProgramTranslationObserver::class)]
class AffiliateProgramTranslation extends Model
{
    protected $fillable = [
        'affiliate_program_id', 'locale', 'name', 'slug', 'payment_term',
        'reporting_period', 'hold', 'about_description', 'commission_description',
        'tools_description', 'referral_description', 'payouts_description',
    ];

    public function affiliateProgram(): BelongsTo
    {
        return $this->belongsTo(AffiliateProgram::class);
    }
}
