<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProTranslation extends Model
{
    protected $fillable = [
        'pro_id',
        'locale',
        'name',
    ];

    public function pro(): BelongsTo
    {
        return $this->belongsTo(Pro::class);
    }
}
