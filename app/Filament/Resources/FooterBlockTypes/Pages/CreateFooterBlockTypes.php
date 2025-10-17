<?php

namespace App\Filament\Resources\FooterBlockTypes\Pages;

use App\Filament\Resources\FooterBlockTypes\FooterBlockTypesResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateFooterBlockTypes extends CreateRecord
{
    protected static string $resource = FooterBlockTypesResource::class;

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
