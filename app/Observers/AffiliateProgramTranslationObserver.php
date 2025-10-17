<?php

namespace App\Observers;

use App\Models\AffiliateProgramTranslation;
use Illuminate\Support\Str;

class AffiliateProgramTranslationObserver
{
    public function saving(AffiliateProgramTranslation $translation): void
    {
        $id = $translation->id;
        $suffix = '-'.$id;

        if (! Str::endsWith($translation->slug, $suffix)) {
            $translation->slug .= $suffix;
            $translation->saveQuietly();
        }
    }
}
