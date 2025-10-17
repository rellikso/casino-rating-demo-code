<?php

namespace App\Filament\Resources\Contras\Pages;

use App\Filament\Resources\Contras\ContraResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditContra extends EditRecord
{
    protected static string $resource = ContraResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $translations = $this->getRecord()->translations->keyBy('locale');
        $locales = config('languages');

        foreach ($locales as $locale) {
            $translation = $translations->get($locale);
            $data['translations'][$locale]['name'] = $translation?->name;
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
                    'name' => $translations['name'],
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
