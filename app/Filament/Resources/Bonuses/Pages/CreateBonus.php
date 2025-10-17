<?php

namespace App\Filament\Resources\Bonuses\Pages;

use App\Filament\Resources\Bonuses\BonusResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateBonus extends CreateRecord
{
    protected static string $resource = BonusResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $record =  static::getModel()::create($data);

        foreach ($data['translations'] as $locale => $translations) {
            $record->translations()->create([
                'locale' => $locale,
                'title' => $translations['title'],
                'slug' => $translations['slug'],
                'description' => $translations['description'],
            ]);
        }

        return $record;
    }
}
