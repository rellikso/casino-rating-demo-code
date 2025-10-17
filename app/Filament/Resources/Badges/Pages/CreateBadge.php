<?php

namespace App\Filament\Resources\Badges\Pages;

use AllowDynamicProperties;
use App\Filament\Resources\Badges\BadgeResource;
use Filament\Resources\Pages\CreateRecord;

#[AllowDynamicProperties]
class CreateBadge extends CreateRecord
{
    protected static string $resource = BadgeResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->translationsData = $data['translations'] ?? [];
        unset($data['translations']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $badge = $this->record;

        foreach ($this->translationsData as $locale => $fields) {
            $badge->translations()->create(array_merge($fields, ['locale' => $locale]));
        }
    }
}
