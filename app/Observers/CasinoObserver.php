<?php

namespace App\Observers;

use App\Models\Casino;
use Illuminate\Support\Str;

class CasinoObserver
{
    public function saving(Casino $casino): void
    {
        $id = $casino->id ?? (Casino::max('id') + 1);
        $suffix = '-'.$id;

        if (! Str::endsWith($casino->slug, $suffix)) {
            $casino->slug .= $suffix;
            $casino->saveQuietly();
        }
    }
}
