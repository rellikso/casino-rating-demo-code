<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FooterBlockTranslation extends Model
{
    protected $fillable = [
        'locale',
        'title',
        'text',
    ];

    public function footerBlock(): BelongsTo
    {
        return $this->belongsTo(FooterBlock::class);
    }
}
