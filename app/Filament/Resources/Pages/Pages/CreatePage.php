<?php

namespace App\Filament\Resources\Pages\Pages;

use AllowDynamicProperties;
use App\Filament\Resources\Pages\PageResource;
use Filament\Resources\Pages\CreateRecord;

#[AllowDynamicProperties]
class CreatePage extends CreateRecord
{
    protected static string $resource = PageResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->translationsData = $data['translations'] ?? [];
        unset($data['translations']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $page = $this->record;

        foreach ($this->translationsData as $locale => $fields) {
            $page->translations()->create(array_merge($fields, ['locale' => $locale]));
        }
    }
}
