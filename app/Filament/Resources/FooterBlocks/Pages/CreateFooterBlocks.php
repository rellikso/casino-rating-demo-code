<?php

namespace App\Filament\Resources\FooterBlocks\Pages;

use App\Filament\Resources\FooterBlocks\FooterBlocksResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateFooterBlocks extends CreateRecord
{
    protected static string $resource = FooterBlocksResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $record = static::getModel()::create($data);

        foreach ($data['translations'] as $locale => $translations) {
            $record->translations()->create([
                'locale' => $locale,
                'title' => $translations['title'],
                'text' => $translations['text'] ?? null,
            ]);
        }

        return $record;
    }
}
