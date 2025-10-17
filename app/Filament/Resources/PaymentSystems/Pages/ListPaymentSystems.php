<?php

namespace App\Filament\Resources\PaymentSystems\Pages;

use App\Filament\Resources\PaymentSystems\PaymentSystemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPaymentSystems extends ListRecords
{
    protected static string $resource = PaymentSystemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
