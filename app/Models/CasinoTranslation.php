<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CasinoTranslation extends Model
{
    protected $fillable = [
        'locale',
        'casino_id',
        'about',
        'payments',
        'withdrawals',
        'bonuses',
        'bonus_title',
        'games',
        'customer_support',
    ];

    public function casino(): BelongsTo
    {
        return $this->belongsTo(Casino::class);
    }

    /*public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class);
    }*/
}
