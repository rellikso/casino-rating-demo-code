<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameTypeTranslation extends Model
{
    protected $fillable = [
        'locale',
        'name',
    ];

    public function gameType(): BelongsTo
    {
        return $this->belongsTo(GameType::class);
    }
}
