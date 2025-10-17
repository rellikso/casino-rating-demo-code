<?php

namespace App\Models;

use App\Observers\PageTranslationObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(PageTranslationObserver::class)]
class PageTranslation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'page_id',
        'locale',
        'title',
        'slug',
        'content',
    ];

    /**
     * Get the page that owns the translation.
     */
    public function page()
    {
        return $this->belongsTo(Page::class);
    }
}
