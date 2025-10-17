<?php

namespace App\Filament\Resources\FooterBlocks\Pages;

use App\Filament\Resources\FooterBlocks\FooterBlocksResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditFooterBlocks extends EditRecord
{
    protected static string $resource = FooterBlocksResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $translations = $this->getRecord()->translations->keyBy('locale');
        $locales = config('languages');

        foreach ($locales as $locale) {
            $translation = $translations->get($locale);
            $data['translations'][$locale]['title'] = $translation?->title;
            $data['translations'][$locale]['text'] = $translation?->text;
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
                    'text' => $translations['text'] ?? null,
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
