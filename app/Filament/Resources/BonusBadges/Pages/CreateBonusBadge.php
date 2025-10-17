<?php

namespace App\Filament\Resources\BonusBadges\Pages;

use AllowDynamicProperties;
use App\Filament\Resources\BonusBadges\BonusBadgeResource;
use Filament\Resources\Pages\CreateRecord;

#[AllowDynamicProperties]
class CreateBonusBadge extends CreateRecord
{
    protected static string $resource = BonusBadgeResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->translationsData = $data['translations'] ?? [];
        unset($data['translations']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $bonusBadge = $this->record;

        foreach ($this->translationsData as $locale => $fields) {
            $bonusBadge->translations()->create(array_merge($fields, ['locale' => $locale]));
        }
    }
}
