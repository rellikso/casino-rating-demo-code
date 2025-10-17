<?php

namespace App\Filament\Resources\Contras\Pages;

use App\Filament\Resources\Contras\ContraResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListContras extends ListRecords
{
    protected static string $resource = ContraResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
