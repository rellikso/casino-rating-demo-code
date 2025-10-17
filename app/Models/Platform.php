<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Platform extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
    ];

    public function casino(): BelongsTo
    {
        return $this->belongsTo(Casino::class);
    }
}
