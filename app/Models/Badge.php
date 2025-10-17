<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Badge extends Model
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
        return $this->hasMany(BadgeTranslation::class);
    }

    public function translation($locale = null): HasOne
    {
        $locale = $locale ?? app()->getLocale();

        return $this->hasOne(BadgeTranslation::class)->where('locale', $locale);
    }

    public function casinos(): BelongsToMany
    {
        return $this->belongsToMany(Casino::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('active', true);
    }
}
