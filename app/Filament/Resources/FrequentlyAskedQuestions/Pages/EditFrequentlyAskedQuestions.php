<?php

namespace App\Filament\Resources\FrequentlyAskedQuestions\Pages;

use App\Filament\Resources\FrequentlyAskedQuestions\FrequentlyAskedQuestionsResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditFrequentlyAskedQuestions extends EditRecord
{
    protected static string $resource = FrequentlyAskedQuestionsResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $translations = $this->getRecord()->translations->keyBy('locale');
        $locales = config('languages');

        foreach ($locales as $locale) {
            $translation = $translations->get($locale);
            $data['translations'][$locale]['question'] = $translation?->question;
            $data['translations'][$locale]['answer'] = $translation?->answer;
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
                    'question' => $translations['question'],
                    'answer' => $translations['answer'],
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
