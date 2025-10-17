<?php

namespace App\Filament\Resources\Bonuses\Pages;

use App\Filament\Resources\Bonuses\BonusResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditBonus extends EditRecord
{
    protected static string $resource = BonusResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $translations = $this->getRecord()->translations->keyBy('locale');
        $locales = config('languages');

        foreach ($locales as $locale) {
            $translation = $translations->get($locale);
            $data['translations'][$locale]['title'] = $translation?->title;
            $data['translations'][$locale]['description'] = $translation?->description;
            $data['translations'][$locale]['slug'] = $translation?->slug;
        }

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $record->update($data);

        foreach ($data['translations'] as $locale => $translations) {
            $record->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'title' => $translations['title'],
                    'description' => $translations['description'],
                    'slug' => $translations['slug'],
                ]
            );
        }

        return $record;
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
