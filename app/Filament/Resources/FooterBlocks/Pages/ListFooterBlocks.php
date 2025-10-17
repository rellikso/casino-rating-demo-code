<?php

namespace App\Filament\Resources\FooterBlocks\Pages;

use App\Filament\Resources\FooterBlocks\FooterBlocksResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFooterBlocks extends ListRecords
{
    protected static string $resource = FooterBlocksResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
