<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Language extends Model
{
    protected $fillable = [
        'iso3',
    ];

    public function casinos(): BelongsToMany
    {
        return $this->belongsToMany(Casino::class);
    }
}
