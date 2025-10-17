<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BannerTranslation extends Model
{
    protected $fillable = [
        'banner_id',
        'locale',
        'text',
    ];

    /**
     * Get the banner that owns the translation.
     */
    public function banner(): BelongsTo
    {
        return $this->belongsTo(Banner::class);
    }
}
