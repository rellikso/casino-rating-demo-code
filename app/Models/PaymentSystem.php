<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PaymentSystem extends Model
{
    protected $fillable = [
        'logo',
        'title',
    ];

    public function casinos(): BelongsToMany
    {
        return $this->belongsToMany(Casino::class);
    }
}
