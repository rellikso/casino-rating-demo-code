<?php

namespace App\Filament\Resources\Banners\Pages;

use AllowDynamicProperties;
use App\Filament\Resources\Banners\BannerResource;
use Filament\Resources\Pages\CreateRecord;

#[AllowDynamicProperties]
class CreateBanner extends CreateRecord
{
    protected static string $resource = BannerResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->translationsData = $data['translations'] ?? [];
        unset($data['translations']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $banner = $this->record;

        foreach ($this->translationsData as $locale => $fields) {
            $banner->translations()->create(array_merge($fields, ['locale' => $locale]));
        }
    }
}
