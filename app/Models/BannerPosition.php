<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BannerPosition extends Model
{
    protected $fillable = [
        'slug',
    ];

    /**
     * Get the translations for the banner position.
     */
    public function translations(): HasMany
    {
        return $this->hasMany(BannerPositionTranslation::class, 'position_id');
    }

    /**
     * Get the translation for a specific locale.
     */
    public function translation($locale = null): ?BannerPositionTranslation
    {
        $locale = $locale ?? app()->getLocale();

        return $this->translations->firstWhere('locale', $locale);
    }
}
