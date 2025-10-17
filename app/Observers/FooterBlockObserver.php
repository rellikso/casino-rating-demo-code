<?php

namespace App\Observers;

use App\Models\FooterBlock;

class FooterBlockObserver
{
    /**
     * Handle the FooterBlock "created" event.
     */
    public function created(FooterBlock $footerBlock): void
    {
        // If the created record is both a block description and active,
        // deactivate all other block descriptions for the same footer block type
        if ($footerBlock->is_block_description && $footerBlock->active) {
            FooterBlock::where('footer_block_type_id', $footerBlock->footer_block_type_id)
                ->where('is_block_description', true)
                ->where('id', '!=', $footerBlock->id)
                ->update(['active' => false]);
        }
    }

    /**
     * Handle the FooterBlock "updated" event.
     */
    public function updated(FooterBlock $footerBlock): void
    {
        // If the updated record is both a block description and active,
        // deactivate all other block descriptions for the same footer block type
        if ($footerBlock->is_block_description && $footerBlock->active) {
            FooterBlock::where('footer_block_type_id', $footerBlock->footer_block_type_id)
                ->where('is_block_description', true)
                ->where('id', '!=', $footerBlock->id)
                ->update(['active' => false]);
        }
    }

    /**
     * Handle the FooterBlock "deleted" event.
     */
    public function deleted(FooterBlock $footerBlock): void
    {
        //
    }

    /**
     * Handle the FooterBlock "restored" event.
     */
    public function restored(FooterBlock $footerBlock): void
    {
        //
    }

    /**
     * Handle the FooterBlock "force deleted" event.
     */
    public function forceDeleted(FooterBlock $footerBlock): void
    {
        //
    }
}
