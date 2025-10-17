<?php

namespace App\Observers;

use App\Models\BonusTranslation;
use Illuminate\Support\Str;

class BonusTranslationObserver
{
    /**
     * Handle the BonusTranslation "saving" event.
     */
    public function saving(BonusTranslation $bonusTranslation): void
    {
        $id = $bonusTranslation->id ?? (BonusTranslation::max('id') + 1);
        $suffix = '-'.$id;

        if (! Str::endsWith($bonusTranslation->slug, $suffix)) {
            $bonusTranslation->slug .= $suffix;
            $bonusTranslation->saveQuietly();
        }
    }

    /**
     * Handle the BonusTranslation "created" event.
     */
    public function created(BonusTranslation $bonusTranslation): void
    {
        //
    }

    /**
     * Handle the BonusTranslation "updated" event.
     */
    public function updated(BonusTranslation $bonusTranslation): void
    {
        //
    }

    /**
     * Handle the BonusTranslation "deleted" event.
     */
    public function deleted(BonusTranslation $bonusTranslation): void
    {
        //
    }

    /**
     * Handle the BonusTranslation "restored" event.
     */
    public function restored(BonusTranslation $bonusTranslation): void
    {
        //
    }

    /**
     * Handle the BonusTranslation "force deleted" event.
     */
    public function forceDeleted(BonusTranslation $bonusTranslation): void
    {
        //
    }
}
