<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FrequentlyAskedQuestionTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'locale',
        'question',
        'answer',
    ];

    public function frequentlyAskedQuestion(): BelongsTo
    {
        return $this->belongsTo(FrequentlyAskedQuestion::class);
    }
}
