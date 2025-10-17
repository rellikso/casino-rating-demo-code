<?php

namespace App\Filament\Resources\Contras\Pages;

use App\Filament\Resources\Contras\ContraResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateContra extends CreateRecord
{
    protected static string $resource = ContraResource::class;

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
