<?php

namespace App\Models;

use App\Observers\BonusObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[ObservedBy([BonusObserver::class])]
class Bonus extends Model
{
    use HasFactory;

    protected $fillable = [
        'promocode',
        'casino_id',
        'max_amount',
        'wagering',
        'freespins',
        'in_stories_presence',
        'story_image',
        'likes_count',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function translations(): HasMany
    {
        return $this->hasMany(BonusTranslation::class);
    }

    public function translation($locale = null): HasOne
    {
        $locale = $locale ?: app()->getLocale();

        return $this->hasOne(BonusTranslation::class)->where('locale', $locale);
    }

    public function getTitleAttribute()
    {
        $locale = app()->getLocale();

        return $this->translations->where('locale', $locale)->first()?->title ?? $this->title;
    }

    public function getDescriptionAttribute()
    {
        return $this->translation()?->description;
    }

    public function casino(): BelongsTo
    {
        return $this->belongsTo(Casino::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q->whereNull('expires_at')
                ->orWhere('expires_at', '>=', now());
        });
    }

    public function bonusType(): BelongsTo
    {
        return $this->belongsTo(BonusType::class);
    }

    public function bonusBadges(): BelongsToMany
    {
        return $this->belongsToMany(BonusBadge::class, 'bonus_badge_bonus');
    }
}
