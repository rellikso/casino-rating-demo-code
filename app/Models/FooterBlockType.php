<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FooterBlockType extends Model
{
    protected $fillable = [
        'system_name',
    ];

    public function translations(): HasMany
    {
        return $this->hasMany(FooterBlockTypeTranslation::class);
    }

    public function translation($locale = null): HasOne
    {
        $locale = $locale ?: app()->getLocale();

        return $this->hasOne(FooterBlockTypeTranslation::class)->where('locale', $locale);
    }

    public function getTitleAttribute()
    {
        return $this->translation()->getResults()?->title;
    }
}
