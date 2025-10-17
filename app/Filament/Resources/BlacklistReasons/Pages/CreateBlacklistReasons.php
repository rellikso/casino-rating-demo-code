<?php

namespace App\Filament\Resources\BlacklistReasons\Pages;

use App\Filament\Resources\BlacklistReasons\BlacklistReasonsResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateBlacklistReasons extends CreateRecord
{
    protected static string $resource = BlacklistReasonsResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $record = static::getModel()::create($data);

        foreach ($data['translations'] as $locale => $translations) {
            $record->translations()->create([
                'locale' => $locale,
                'title' => $translations['title'],
            ]);
        }

        return $record;
    }
}
