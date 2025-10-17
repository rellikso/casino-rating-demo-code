<?php

namespace App\Filament\Resources\BannerPositions\Pages;

use AllowDynamicProperties;
use App\Filament\Resources\BannerPositions\BannerPositionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

#[AllowDynamicProperties]
class EditBannerPosition extends EditRecord
{
    protected static string $resource = BannerPositionResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load translations
        $translations = [];
        foreach ($this->record->translations as $translation) {
            $translations[$translation->locale] = [
                'name' => $translation->name,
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
        $bannerPosition = $this->record;

        // Update or create translations
        foreach ($this->translationsData as $locale => $fields) {
            $bannerPosition->translations()->updateOrCreate(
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
