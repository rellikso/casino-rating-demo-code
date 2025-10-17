<?php

namespace App\Filament\Resources\Pros\Pages;

use App\Filament\Resources\Pros\ProResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreatePro extends CreateRecord
{
    protected static string $resource = ProResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $record = static::getModel()::create($data);

        foreach ($data['translations'] as $locale => $translations) {
            $record->translations()->create([
                'locale' => $locale,
                'name' => $translations['name'],
            ]);
        }

        return $record;
    }
}
