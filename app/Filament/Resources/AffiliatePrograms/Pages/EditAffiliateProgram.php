<?php

namespace App\Filament\Resources\AffiliatePrograms\Pages;

use App\Filament\Resources\AffiliatePrograms\AffiliateProgramResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditAffiliateProgram extends EditRecord
{
    protected static string $resource = AffiliateProgramResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $record->update($data);

        if (isset($data['translations'])) {
            foreach ($data['translations'] as $locale => $translations) {
                $record->translations()->updateOrCreate(
                    ['locale' => $locale],
                    $translations
                );
            }
        }

        return $record;
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $translations = $this->getRecord()->translations->keyBy('locale');
        $locales = config('languages');

        foreach ($locales as $locale) {
            $translation = $translations->get($locale);
            $data['translations'][$locale]['name'] = $translation?->translated_name;
            $data['translations'][$locale]['slug'] = $translation?->slug;
            $data['translations'][$locale]['about_description'] = $translation?->about_description;
            $data['translations'][$locale]['commission_description'] = $translation?->commission_description;
            $data['translations'][$locale]['tools_description'] = $translation?->tools_description;
            $data['translations'][$locale]['referral_description'] = $translation?->referral_description;
            $data['translations'][$locale]['payouts_description'] = $translation?->payouts_description;
            $data['translations'][$locale]['payment_term'] = $translation?->payment_term;
            $data['translations'][$locale]['reporting_period'] = $translation?->reporting_period;
            $data['translations'][$locale]['hold'] = $translation?->hold;
        }

        return $data;
    }
}
