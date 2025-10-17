<?php

namespace App\Filament\Resources\BonusTypes\Pages;

use App\Filament\Resources\BonusTypes\BonusTypeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBonusType extends EditRecord
{
    protected static string $resource = BonusTypeResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load translations
        $translations = $this->record->translations->keyBy('locale')->toArray();
        $data['translations'] = $translations;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Handle translations
        $translations = [];
        $locales = config('languages');

        foreach ($locales as $locale) {
            if (isset($data['translations'][$locale])) {
                $translations[$locale] = $data['translations'][$locale];
                unset($data['translations'][$locale]);
            }
        }

        $data['translations'] = $translations;

        return $data;
    }

    protected function afterSave(): void
    {
        // Update translations
        $locales = config('languages');
        $translationsData = $this->data['translations'] ?? [];

        foreach ($locales as $locale) {
            $translation = $this->record->translations()->where('locale', $locale)->first();

            if (isset($translationsData[$locale])) {
                if ($translation) {
                    $translation->update($translationsData[$locale]);
                } else {
                    $this->record->translations()->create(array_merge(
                        $translationsData[$locale],
                        ['locale' => $locale]
                    ));
                }
            } elseif ($translation) {
                $translation->delete();
            }
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
