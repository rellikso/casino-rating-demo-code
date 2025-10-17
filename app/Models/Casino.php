<?php

namespace App\Models;

use App\Observers\CasinoObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[ObservedBy([CasinoObserver::class])]
class Casino extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'url', 'logo', 'photo', 'icon', 'shadow_color', 'is_blacklisted', 'min_deposit', 'wagering',
        'rating_editors', 'rating_speed', 'rating_reliability',
        'bount_bonuses', 'for_highrollers', 'mobile_version',
        'affiliate_program', 'bookmaker', 'payout_min', 'payout_max',
        'min_withdrawal', 'max_withdrawal', 'win_rate', 'games_number',
    ];

    public function translations(): HasMany
    {
        return $this->hasMany(CasinoTranslation::class);
    }

    public function translation($locale = null): HasOne
    {
        $locale = $locale ?: app()->getLocale();

        return $this
            ->hasOne(CasinoTranslation::class)
            ->where('locale', $locale);
    }

    public function getAboutAttribute()
    {
        return $this->translation()?->about;
    }

    public function getPaymentsAttribute()
    {
        return $this->translation()?->payments;
    }

    public function getWithdrawalsAttribute()
    {
        return $this->translation()?->withdrawals;
    }

    public function getTranslatedBonusesAttribute()
    {
        return $this->translation()?->bonuses;
    }

    public function getTranslatedGamesAttribute()
    {
        return $this->translation()?->games;
    }

    public function getCustomerSupportAttribute()
    {
        return $this->translation()?->customer_support;
    }

    public function getBonusTitleAttribute()
    {
        return $this->translation()?->bonus_title;
    }

    public function providers(): BelongsToMany
    {
        return $this->belongsToMany(Provider::class);
    }

    public function paymentSystems(): BelongsToMany
    {
        return $this->belongsToMany(PaymentSystem::class);
    }

    public function devices(): BelongsToMany
    {
        return $this->belongsToMany(Device::class);
    }

    public function games(): BelongsToMany
    {
        return $this->belongsToMany(Game::class);
    }

    public function bonuses(): HasMany
    {
        return $this->hasMany(Bonus::class);
    }

    public function blacklistReasons(): BelongsToMany
    {
        return $this->belongsToMany(BlacklistingReason::class, 'casino_blacklisting_reason');
    }

    public function getBlacklistReasonTitlesAttribute(): string
    {
        return $this->blacklistReasons
            ->map(fn ($r) => $r->title) // твой аксессор title подтянет перевод
            ->implode('<br />');
    }

    public function affiliatePrograms(): HasMany
    {
        return $this->hasMany(AffiliateProgram::class);
    }

    public function similarCasinos(): BelongsToMany
    {
        return $this->belongsToMany(Casino::class, 'casino_similar_casino', 'casino_id', 'similar_casino_id');
    }

    public function languages(): BelongsToMany
    {
        return $this->belongsToMany(Language::class);
    }

    public function badges(): BelongsToMany
    {
        return $this->belongsToMany(Badge::class);
    }

    public function currencies(): BelongsToMany
    {
        return $this->belongsToMany(Currency::class);
    }

    public function pros(): BelongsToMany
    {
        return $this->belongsToMany(Pro::class);
    }

    public function contras(): BelongsToMany
    {
        return $this->belongsToMany(Contra::class);
    }

    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }
}
