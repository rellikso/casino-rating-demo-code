<?php

namespace App\Filament\Resources\Pages\Pages;

use AllowDynamicProperties;
use App\Filament\Resources\Pages\PageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

#[AllowDynamicProperties]
class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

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
        $page = $this->record;

        foreach ($this->translationsData as $locale => $fields) {
            $page->translations()->updateOrCreate(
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
                $mainData['translations'][$locale]['title'] = $translation?->title;
                $mainData['translations'][$locale]['slug'] = $translation?->slug;
                $mainData['translations'][$locale]['content'] = $translation?->content;
            }

            $this->form->fill($mainData);
        }
    }
}
