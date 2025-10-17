<?php

namespace App\Filament\Resources\GameTypes\Pages;

use App\Filament\Resources\GameTypes\GameTypeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateGameType extends CreateRecord
{
    protected static string $resource = GameTypeResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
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

    protected function afterCreate(): void
    {
        // Create translations
        $locales = config('languages');
        $translationsData = $this->data['translations'] ?? [];

        foreach ($locales as $locale) {
            if (isset($translationsData[$locale])) {
                $this->record->translations()->create(array_merge(
                    $translationsData[$locale],
                    ['locale' => $locale]
                ));
            }
        }
    }
}
