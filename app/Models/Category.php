<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'icon',
        'filter_field',
        'filter_value',
        'sort_order',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'sort_order' => 'integer',
        'filter_value' => 'array',
    ];

    public function translations(): HasMany
    {
        return $this->hasMany(CategoryTranslation::class);
    }

    public function translation($locale = null): HasOne
    {
        $locale = $locale ?? app()->getLocale();

        return $this->hasOne(CategoryTranslation::class)->where('locale', $locale);
    }

    public function getNameAttribute()
    {
        return $this->translation()?->name;
    }

    public function getSlugAttribute()
    {
        return $this->translation()?->slug;
    }

    /**
     * Scope a query to only include active footer blocks.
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
