<?php

namespace App\Filament\Resources\BlacklistReasons\Pages;

use App\Filament\Resources\BlacklistReasons\BlacklistReasonsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBlacklistReasons extends ListRecords
{
    protected static string $resource = BlacklistReasonsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
