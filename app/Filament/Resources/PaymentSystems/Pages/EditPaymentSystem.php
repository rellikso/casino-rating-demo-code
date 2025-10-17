<?php

namespace App\Filament\Resources\PaymentSystems\Pages;

use App\Filament\Resources\PaymentSystems\PaymentSystemResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPaymentSystem extends EditRecord
{
    protected static string $resource = PaymentSystemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
