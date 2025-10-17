<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GameType extends Model
{
    use HasFactory;

    protected $fillable = [
        'system_name',
        'sort_order',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function translations(): HasMany
    {
        return $this->hasMany(GameTypeTranslation::class);
    }

    public function translation($locale = null)
    {
        $locale = $locale ?? app()->getLocale();

        return $this->hasOne(GameTypeTranslation::class)->where('locale', $locale);
    }

    public function getNameAttribute()
    {
        return $this->translation()?->first()?->name;
    }

    public function games(): HasMany
    {
        return $this->hasMany(Game::class);
    }

    /**
     * Scope a query to only include active game types.
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('active', true);
    }
}
