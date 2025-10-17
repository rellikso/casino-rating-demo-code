<?php

namespace App\Filament\Resources\Categories\Pages;

use AllowDynamicProperties;
use App\Filament\Resources\Categories\CategoryResource;
use Filament\Resources\Pages\CreateRecord;

#[AllowDynamicProperties]
class CreateCategory extends CreateRecord
{
    protected static string $resource = CategoryResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->translationsData = $data['translations'] ?? [];
        unset($data['translations']);

        if (array_key_exists('filter_value_column', $data)) {
            $data['filter_value'] = $data['filter_value_column'];
            unset($data['filter_value_column']);
        }

        if (array_key_exists('filter_value_relation', $data)) {
            $data['filter_value'] = json_encode($data['filter_value_relation']);
            unset($data['filter_value_booolean']);
        }

        if (array_key_exists('filter_value_boolean', $data)) {
            $data['filter_value'] = (int) $data['filter_value_boolean'];
            unset($data['filter_value_boolean']);
        }

        if (array_key_exists('filter_value_date', $data)) {
            $data['filter_value'] = (int) $data['filter_value_date'];
            unset($data['filter_value_date']);
        }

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
