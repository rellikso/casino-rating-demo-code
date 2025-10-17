<?php

namespace App\Filament\Resources\Banners\Pages;

use AllowDynamicProperties;
use App\Filament\Resources\Banners\BannerResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

#[AllowDynamicProperties]
class EditBanner extends EditRecord
{
    protected static string $resource = BannerResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load translations
        $translations = [];
        foreach ($this->record->translations as $translation) {
            $translations[$translation->locale] = [
                'text' => $translation->text,
            ];
        }

        $data['translations'] = $translations;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->translationsData = $data['translations'] ?? [];
        unset($data['translations']);

        return $data;
    }

    protected function afterSave(): void
    {
        $banner = $this->record;

        // Update or create translations
        foreach ($this->translationsData as $locale => $fields) {
            $banner->translations()->updateOrCreate(
                ['locale' => $locale],
                $fields
            );
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
