<?php

namespace App\Filament\Resources\DiagramParts\Pages;

use App\Filament\Resources\DiagramParts\DiagramPartsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDiagramParts extends ListRecords
{
    protected static string $resource = DiagramPartsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
