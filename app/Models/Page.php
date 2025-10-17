<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Page extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'active' => 'boolean',
    ];

    /**
     * Get the translations for the page.
     */
    public function translations(): HasMany
    {
        return $this->hasMany(PageTranslation::class);
    }

    /**
     * Get the translation for a specific locale.
     */
    public function translation($locale = null): HasOne
    {
        $locale = $locale ?? app()->getLocale();

        return $this->hasOne(PageTranslation::class)->where('locale', $locale);
    }

    /**
     * Scope a query to only include active pages.
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('active', 1);
    }

    /**
     * Get the title for the current locale.
     */
    public function getTitleAttribute()
    {
        return $this->translation()?->title;
    }

    /**
     * Get the slug for the current locale.
     */
    public function getSlugAttribute()
    {
        return $this->translation()?->slug;
    }

    /**
     * Get the content for the current locale.
     */
    public function getContentAttribute()
    {
        return $this->translation()?->content;
    }

    /**
     * Get the translation for the current locale (for table display).
     */
    public function getTranslationAttribute()
    {
        return $this->translation();
    }
}
