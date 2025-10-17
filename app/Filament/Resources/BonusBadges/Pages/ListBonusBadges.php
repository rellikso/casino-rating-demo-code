<?php

namespace App\Filament\Resources\BonusBadges\Pages;

use App\Filament\Resources\BonusBadges\BonusBadgeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBonusBadges extends ListRecords
{
    protected static string $resource = BonusBadgeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
