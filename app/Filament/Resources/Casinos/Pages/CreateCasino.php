<?php

namespace App\Filament\Resources\Casinos\Pages;

use AllowDynamicProperties;
use App\Filament\Resources\Casinos\CasinoResource;
use App\Models\Casino;
use Filament\Resources\Pages\CreateRecord;

#[AllowDynamicProperties]
class CreateCasino extends CreateRecord
{
    protected static string $resource = CasinoResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->translationsData = $data['translations'] ?? [];
        unset($data['translations']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $casino = $this->record;

        foreach ($this->translationsData as $locale => $fields) {
            $casino->translations()->create(array_merge($fields, ['locale' => $locale]));
        }

        // Attach similar casinos
        if (! empty($this->data['similar_casinos'])) {
            $similarIds = array_unique(array_filter($this->data['similar_casinos'], fn ($id) => $id !== $casino->id));

            $casino->similarCasinos()->syncWithoutDetaching($similarIds);

            $reverseRelations = [];
            foreach ($similarIds as $id) {
                $reverseRelations[$id] = [$casino->id]; // ключ — casino_id, значение — массив с похожим
            }

            $relatedCasinos = Casino::whereIn('id', $similarIds)->get();
            foreach ($relatedCasinos as $related) {
                $related->similarCasinos()->syncWithoutDetaching([$casino->id]);
            }
        }
    }
}
