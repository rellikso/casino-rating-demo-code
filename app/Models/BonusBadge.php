<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BonusBadge extends Model
{
    use HasFactory;

    protected $fillable = [
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function translations(): HasMany
    {
        return $this->hasMany(BonusBadgeTranslation::class);
    }

    public function translation($locale = null): HasOne
    {
        $locale = $locale ?? app()->getLocale();

        return $this->hasOne(BonusBadgeTranslation::class)->where('locale', $locale);
    }

    public function bonuses(): BelongsToMany
    {
        return $this->belongsToMany(Bonus::class, 'bonus_badge_bonus');
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('active', true);
    }
}