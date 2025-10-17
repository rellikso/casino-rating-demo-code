<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BannerPositionTranslation extends Model
{
    protected $fillable = [
        'position_id',
        'locale',
        'name',
    ];

    /**
     * Get the banner position that owns the translation.
     */
    public function bannerPosition(): BelongsTo
    {
        return $this->belongsTo(BannerPosition::class);
    }
}
