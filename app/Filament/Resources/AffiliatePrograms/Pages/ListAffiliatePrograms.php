<?php

namespace App\Filament\Resources\AffiliatePrograms\Pages;

use App\Filament\Resources\AffiliatePrograms\AffiliateProgramResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAffiliatePrograms extends ListRecords
{
    protected static string $resource = AffiliateProgramResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
