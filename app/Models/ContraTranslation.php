<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContraTranslation extends Model
{
    protected $fillable = [
        'contra_id',
        'locale',
        'name',
    ];

    public function contra(): BelongsTo
    {
        return $this->belongsTo(Contra::class);
    }
}
