<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlacklistingReasonTranslation extends Model
{
    protected $fillable = ['locale', 'title'];

    public function blacklistingReason(): BelongsTo
    {
        return $this->belongsTo(BlacklistingReason::class);
    }
}
