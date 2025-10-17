<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BonusBadgeTranslation extends Model
{
    use HasFactory;
    protected $fillable = [
        'bonus_badge_id',
        'locale',
        'title',
        'description',
    ];

    public function bonusBadge(): BelongsTo
    {
        return $this->belongsTo(BonusBadge::class);
    }
}