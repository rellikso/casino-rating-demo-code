<?php

namespace App\Models;

use App\Observers\BannerObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[ObservedBy([BannerObserver::class])]
class Banner extends Model
{
    protected $fillable = [
        'position_id',
        'casino_id',
        'image',
        'expires_at',
        'active',
    ];

    protected $dates = [
        'expires_at',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    /**
     * Get the banner position that owns the banner.
     */
    public function position(): BelongsTo
    {
        return $this->belongsTo(BannerPosition::class, 'position_id');
    }

    /**
     * Get the casino that owns the banner.
     */
    public function casino(): BelongsTo
    {
        return $this->belongsTo(Casino::class);
    }

    /**
     * Get the translations for the banner.
     */
    public function translations(): HasMany
    {
        return $this->hasMany(BannerTranslation::class);
    }

    public function translation($locale = null): HasOne
    {
        $locale = $locale ?: app()->getLocale();

        return $this->hasOne(BannerTranslation::class)->where('locale', $locale);
    }

    public function getTextAttribute()
    {
        $locale = app()->getLocale();

        return $this->translations->where('locale', $locale)->first()?->text ?? $this->text;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q
                ->where('active', true)
                ->where(function ($q2) {
                    $q2->whereNull('expires_at')
                        ->orWhere('expires_at', '>=', now());
                });
        });
    }
}
