<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FrequentlyAskedQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'sort_order',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function translations(): HasMany
    {
        return $this->hasMany(FrequentlyAskedQuestionTranslation::class);
    }

    public function translation($locale = null): HasOne
    {
        $locale = $locale ?: app()->getLocale();

        return $this->hasOne(FrequentlyAskedQuestionTranslation::class)->where('locale', $locale);
    }

    public function getQuestionAttribute()
    {
        return $this->translation()->getResults()?->question;
    }

    public function getAnswerAttribute()
    {
        return $this->translation()->getResults()?->answer;
    }

    /**
     * Scope a query to only include active FAQ items.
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
