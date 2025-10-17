<?php

namespace App\Filament\Resources\Pros\Pages;

use App\Filament\Resources\Pros\ProResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPros extends ListRecords
{
    protected static string $resource = ProResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
