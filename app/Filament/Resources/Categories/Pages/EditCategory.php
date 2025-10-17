<?php

namespace App\Filament\Resources\Categories\Pages;

use AllowDynamicProperties;
use App\Filament\Resources\Categories\CategoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

#[AllowDynamicProperties]
class EditCategory extends EditRecord
{
    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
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
            $data['filter_value'] = $data['filter_value_date'];
            unset($data['filter_value_date']);
        }

        return $data;
    }

    protected function afterSave(): void
    {
        $category = $this->record;

        foreach ($this->translationsData as $locale => $fields) {
            $category->translations()->updateOrCreate(
                ['locale' => $locale],
                array_merge($fields, ['locale' => $locale])
            );
        }
    }

    public function mount(int|string $record): void
    {
        parent::mount($record);

        if ($this->record) {
            $mainData = $this->record->toArray();
            $translations = $this->record->translations->keyBy('locale');
            $locales = config('languages');

            foreach ($locales as $locale) {
                $translation = $translations->get($locale);
                $mainData['translations'][$locale]['name'] = $translation?->name;
                $mainData['translations'][$locale]['slug'] = $translation?->slug;
            }

            $this->form->fill($mainData);
        }
    }
}
