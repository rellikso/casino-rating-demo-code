<?php

namespace App\Filament\Resources\Casinos\Pages;

use AllowDynamicProperties;
use App\Filament\Resources\Casinos\CasinoResource;
use App\Models\Casino;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

#[AllowDynamicProperties]
class EditCasino extends EditRecord
{
    protected static string $resource = CasinoResource::class;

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
        $this->record->similarCasinos()->sync($this->data['similar_casinos']);

        $casino = $this->record;

        foreach ($this->translationsData as $locale => $fields) {
            $casino->translations()->updateOrCreate(
                ['locale' => $locale],
                array_merge($fields, ['locale' => $locale])
            );
        }

        // Sync similar casinos
        $similarIds = $this->record->similarCasinos()->pluck('casinos.id');
        foreach ($similarIds as $similarId) {
            $similarCasino = Casino::find($similarId);
            $similarCasino->similarCasinos()->syncWithoutDetaching($this->record->id);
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
                $mainData['translations'][$locale]['about'] = $translation?->about;
                $mainData['translations'][$locale]['payments'] = $translation?->payments;
                $mainData['translations'][$locale]['withdrawals'] = $translation?->withdrawals;
                $mainData['translations'][$locale]['bonuses'] = $translation?->bonuses;
                $mainData['translations'][$locale]['games'] = $translation?->games;
                $mainData['translations'][$locale]['customer_support'] = $translation?->customer_support;
            }

            $this->form->fill($mainData);
        }
    }
}
