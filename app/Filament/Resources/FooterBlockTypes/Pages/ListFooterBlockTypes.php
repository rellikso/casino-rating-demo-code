<?php

namespace App\Filament\Resources\FooterBlockTypes\Pages;

use App\Filament\Resources\FooterBlockTypes\FooterBlockTypesResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFooterBlockTypes extends ListRecords
{
    protected static string $resource = FooterBlockTypesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
