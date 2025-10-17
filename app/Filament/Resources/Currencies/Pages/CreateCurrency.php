<?php

namespace App\Filament\Resources\Currencies\Pages;

use AllowDynamicProperties;
use App\Filament\Resources\Currencies\CurrencyResource;
use Filament\Resources\Pages\CreateRecord;

#[AllowDynamicProperties]
class CreateCurrency extends CreateRecord
{
    protected static string $resource = CurrencyResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->translationsData = $data['translations'] ?? [];
        unset($data['translations']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $category = $this->record;

        foreach ($this->translationsData as $locale => $fields) {
            $category->translations()->create(array_merge($fields, ['locale' => $locale]));
        }
    }
}
