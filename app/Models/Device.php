<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'logo',
        'title',
    ];

    public function casinos(): BelongsToMany
    {
        return $this->belongsToMany(Casino::class);
    }
}
