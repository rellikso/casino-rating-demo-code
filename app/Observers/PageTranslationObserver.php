<?php

namespace App\Observers;

use App\Models\PageTranslation;
use Illuminate\Support\Str;

class PageTranslationObserver
{
    /**
     * Handle the PageTranslation "saving" event.
     */
    public function saving(PageTranslation $pageTranslation): void
    {
        $id = $pageTranslation->id ?? (PageTranslation::max('id') + 1);
        $suffix = '-'.$id;

        if (! Str::endsWith($pageTranslation->slug, $suffix)) {
            $pageTranslation->slug .= $suffix;
            $pageTranslation->saveQuietly();
        }
    }

    /**
     * Handle the PageTranslation "created" event.
     */
    public function created(PageTranslation $pageTranslation): void
    {
        //
    }

    /**
     * Handle the PageTranslation "updated" event.
     */
    public function updated(PageTranslation $pageTranslation): void
    {
        //
    }

    /**
     * Handle the PageTranslation "deleted" event.
     */
    public function deleted(PageTranslation $pageTranslation): void
    {
        //
    }

    /**
     * Handle the PageTranslation "restored" event.
     */
    public function restored(PageTranslation $pageTranslation): void
    {
        //
    }

    /**
     * Handle the PageTranslation "force deleted" event.
     */
    public function forceDeleted(PageTranslation $pageTranslation): void
    {
        //
    }
}
