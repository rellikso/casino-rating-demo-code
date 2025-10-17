<?php

namespace App\Filament\Resources\AffiliatePrograms\Pages;

use App\Filament\Resources\AffiliatePrograms\AffiliateProgramResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateAffiliateProgram extends CreateRecord
{
    protected static string $resource = AffiliateProgramResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $record = static::getModel()::create($data);

        if (isset($data['translations'])) {
            foreach ($data['translations'] as $locale => $translations) {
                $record->translations()->create(array_merge($translations, ['locale' => $locale]));
            }
        }

        return $record;
    }
}
