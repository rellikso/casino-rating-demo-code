<?php

namespace App\Observers;

use App\Models\Bonus;

class BonusObserver
{
    /**
     * Handle the Bonus "saving" event.
     */
    public function saving(Bonus $bonus): void
    {
        // Slug logic is now handled in BonusTranslationObserver
    }

    /**
     * Handle the Bonus "created" event.
     */
    public function created(Bonus $bonus): void
    {
        //
    }

    /**
     * Handle the Bonus "updated" event.
     */
    public function updated(Bonus $bonus): void
    {
        //
    }

    /**
     * Handle the Bonus "deleted" event.
     */
    public function deleted(Bonus $bonus): void
    {
        //
    }

    /**
     * Handle the Bonus "restored" event.
     */
    public function restored(Bonus $bonus): void
    {
        //
    }

    /**
     * Handle the Bonus "force deleted" event.
     */
    public function forceDeleted(Bonus $bonus): void
    {
        //
    }
}
