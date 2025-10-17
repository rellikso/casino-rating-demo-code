<?php

namespace App\Filament\Resources\BannerPositions\Pages;

use AllowDynamicProperties;
use App\Filament\Resources\BannerPositions\BannerPositionResource;
use Filament\Resources\Pages\CreateRecord;

#[AllowDynamicProperties]
class CreateBannerPosition extends CreateRecord
{
    protected static string $resource = BannerPositionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->translationsData = $data['translations'] ?? [];
        unset($data['translations']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $bannerPosition = $this->record;

        foreach ($this->translationsData as $locale => $fields) {
            $bannerPosition->translations()->create(array_merge($fields, ['locale' => $locale]));
        }
    }
}
