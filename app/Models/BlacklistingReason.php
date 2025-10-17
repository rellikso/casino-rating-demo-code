<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BlacklistingReason extends Model
{
    public function translations(): HasMany
    {
        return $this->hasMany(BlacklistingReasonTranslation::class);
    }

    public function translation($locale = null): HasOne
    {
        $locale = $locale ?: app()->getLocale();

        return $this->hasOne(BlacklistingReasonTranslation::class)->where('locale', $locale);
    }

    public function casinos(): BelongsToMany
    {
        return $this->belongsToMany(Casino::class, 'casino_blacklisting_reason');
    }

    public function getTitleAttribute()
    {
        return $this->translation()->getResults()?->title;
    }
}
