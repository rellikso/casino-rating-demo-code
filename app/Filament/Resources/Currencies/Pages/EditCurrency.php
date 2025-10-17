<?php

namespace App\Filament\Resources\Currencies\Pages;

use AllowDynamicProperties;
use App\Filament\Resources\Currencies\CurrencyResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

#[AllowDynamicProperties]
class EditCurrency extends EditRecord
{
    protected static string $resource = CurrencyResource::class;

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
            }

            $this->form->fill($mainData);
        }
    }
}
