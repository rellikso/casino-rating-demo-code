<?php

namespace App\Filament\Resources\FrequentlyAskedQuestions\Pages;

use App\Filament\Resources\FrequentlyAskedQuestions\FrequentlyAskedQuestionsResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateFrequentlyAskedQuestions extends CreateRecord
{
    protected static string $resource = FrequentlyAskedQuestionsResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $record = static::getModel()::create($data);

        foreach ($data['translations'] as $locale => $translations) {
            $record->translations()->create([
                'locale' => $locale,
                'question' => $translations['question'],
                'answer' => $translations['answer'],
            ]);
        }

        return $record;
    }
}
