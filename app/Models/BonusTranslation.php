<?php

namespace App\Models;

use App\Observers\BonusTranslationObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ObservedBy(BonusTranslationObserver::class)]
class BonusTranslation extends Model
{
    protected $fillable = ['locale', 'title', 'description', 'slug'];

    public function bonus(): BelongsTo
    {
        return $this->belongsTo(Bonus::class);
    }
}
