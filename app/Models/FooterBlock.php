<?php

namespace App\Models;

use App\Observers\FooterBlockObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[ObservedBy([FooterBlockObserver::class])]
class FooterBlock extends Model
{
    protected $fillable = [
        'footer_block_type_id',
        'icon',
        'is_block_description',
        'sort_order',
        'active',
    ];

    protected $casts = [
        'is_block_description' => 'boolean',
        'active' => 'boolean',
    ];

    public function footerBlockType(): BelongsTo
    {
        return $this->belongsTo(FooterBlockType::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(FooterBlockTranslation::class);
    }

    public function translation($locale = null): HasOne
    {
        $locale = $locale ?: app()->getLocale();

        return $this->hasOne(FooterBlockTranslation::class)->where('locale', $locale);
    }

    public function getTitleAttribute()
    {
        return $this->translation()->getResults()?->title;
    }

    public function getTextAttribute()
    {
        return $this->translation()->getResults()?->text;
    }

    /**
     * Scope a query to only include active footer blocks.
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('active', true);
    }
}
