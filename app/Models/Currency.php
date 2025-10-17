<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Currency extends Model
{
    use HasFactory;

    protected $fillable = [
        'iso3',
        'sort_order',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function translations(): HasMany
    {
        return $this->hasMany(CurrencyTranslation::class);
    }

    public function translation($locale = null)
    {
        $locale = $locale ?? app()->getLocale();

        return $this->hasOne(CurrencyTranslation::class)->where('locale', $locale);
    }

    public function getNameAttribute()
    {
        return $this->translation()?->first()?->name;
    }

    public function casinos(): BelongsToMany
    {
        return $this->belongsToMany(Casino::class);
    }

    /**
     * Scope a query to only include active currencies.
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('active', true);
    }

    /**
     * Scope a query to order FAQ items by sort order.
     */
    public function scopeOrdered(Builder $query): void
    {
        $query
            ->orderBy('sort_order')
            ->orderByDesc('updated_at');
    }
}
