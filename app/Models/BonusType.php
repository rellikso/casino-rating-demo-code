<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BonusType extends Model
{
    use HasFactory;

    protected $fillable = [
        'sort_order',
        'active',
        'icon',
        'system_name',
    ];

    protected $casts = [
        'active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function translations(): HasMany
    {
        return $this->hasMany(BonusTypeTranslation::class);
    }

    public function translation($locale = null)
    {
        $locale = $locale ?? app()->getLocale();

        return $this->hasOne(BonusTypeTranslation::class)->where('locale', $locale);
    }

    public function getNameAttribute()
    {
        return $this->translation()?->first()?->name;
    }

    public function bonuses(): HasMany
    {
        return $this->hasMany(Bonus::class);
    }

    /**
     * Scope a query to only include active footer blocks.
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('active', true);
    }
}
