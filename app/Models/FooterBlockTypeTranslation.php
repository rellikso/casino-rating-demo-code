<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FooterBlockTypeTranslation extends Model
{
    protected $fillable = ['locale', 'title'];

    public function footerBlockType(): BelongsTo
    {
        return $this->belongsTo(FooterBlockType::class);
    }
}
