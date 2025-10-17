<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiagramPartTranslation extends Model
{
    protected $fillable = [
        'locale',
        'title',
    ];

    public function diagramPart(): BelongsTo
    {
        return $this->belongsTo(DiagramPart::class);
    }
}
