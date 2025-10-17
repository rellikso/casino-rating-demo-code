<?php

namespace App\Filament\Resources\DiagramParts\Pages;

use App\Filament\Resources\DiagramParts\DiagramPartsResource;
use App\Models\DiagramPart;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditDiagramParts extends EditRecord
{
    protected static string $resource = DiagramPartsResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load all diagram parts for the repeater
        $diagramParts = DiagramPart::with('translations')->orderBy('sort_order')->get();

        $repeaterData = [];

        foreach ($diagramParts as $part) {
            $translations = $part->translations->keyBy('locale');

            $repeaterData[] = [
                'color' => $part->color,
                'percent' => $part->percent,
                'active' => $part->active,
                'sort_order' => $part->sort_order,
                'translations' => [
                    'ru' => ['title' => $translations->get('ru')?->title],
                    'en' => ['title' => $translations->get('en')?->title],
                    'tr' => ['title' => $translations->get('tr')?->title],
                ],
            ];
        }

        return [
            'diagram_parts' => $repeaterData,
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        // Process repeater data to update diagram parts
        $diagramPartsData = $data['diagram_parts'] ?? [];

        // Clear existing diagram parts
        DiagramPart::query()->delete();

        // Create new diagram parts
        foreach ($diagramPartsData as $partData) {
            $diagramPart = DiagramPart::create([
                'color' => $partData['color'],
                'percent' => $partData['percent'],
                'active' => $partData['active'] ?? true,
                'sort_order' => $partData['sort_order'] ?? 0,
            ]);

            // Create translations
            $locales = config('languages');
            foreach ($locales as $locale) {
                if (isset($partData['translations'][$locale]['title'])) {
                    $diagramPart->translations()->create([
                        'locale' => $locale,
                        'title' => $partData['translations'][$locale]['title'],
                    ]);
                }
            }
        }

        // Return the first created diagram part or a dummy record
        return DiagramPart::first() ?? new DiagramPart;
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
