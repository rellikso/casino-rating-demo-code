<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BonusTypeTranslation extends Model
{
    protected $fillable = [
        'locale',
        'name',
    ];

    public function bonusType(): BelongsTo
    {
        return $this->belongsTo(BonusType::class);
    }
}
