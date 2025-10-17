<?php

namespace App\Filament\Resources\FooterBlockTypes\Pages;

use App\Filament\Resources\FooterBlockTypes\FooterBlockTypesResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditFooterBlockTypes extends EditRecord
{
    protected static string $resource = FooterBlockTypesResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $translations = $this->getRecord()->translations->keyBy('locale');
        $locales = config('languages');

        foreach ($locales as $locale) {
            $translation = $translations->get($locale);
            $data['translations'][$locale]['title'] = $translation?->title;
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
