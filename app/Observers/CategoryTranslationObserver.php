<?php

namespace App\Observers;

use App\Models\CategoryTranslation;
use Illuminate\Support\Str;

class CategoryTranslationObserver
{
    /**
     * Handle the CategoryTranslation "saving" event.
     */
    public function saving(CategoryTranslation $categoryTranslation): void
    {
        $id = $categoryTranslation->id ?? (CategoryTranslation::max('id') + 1);
        $suffix = '-'.$id;

        if (! Str::endsWith($categoryTranslation->slug, $suffix)) {
            $categoryTranslation->slug .= $suffix;
            $categoryTranslation->saveQuietly();
        }
    }

    /**
     * Handle the CategoryTranslation "created" event.
     */
    public function created(CategoryTranslation $categoryTranslation): void
    {
        //
    }

    /**
     * Handle the CategoryTranslation "updated" event.
     */
    public function updated(CategoryTranslation $categoryTranslation): void
    {
        //
    }

    /**
     * Handle the CategoryTranslation "deleted" event.
     */
    public function deleted(CategoryTranslation $categoryTranslation): void
    {
        //
    }

    /**
     * Handle the CategoryTranslation "restored" event.
     */
    public function restored(CategoryTranslation $categoryTranslation): void
    {
        //
    }

    /**
     * Handle the CategoryTranslation "force deleted" event.
     */
    public function forceDeleted(CategoryTranslation $categoryTranslation): void
    {
        //
    }
}
