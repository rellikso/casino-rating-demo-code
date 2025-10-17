<?php

namespace App\Filament\Resources\DiagramParts\Pages;

use App\Filament\Resources\DiagramParts\DiagramPartsResource;
use App\Models\DiagramPart;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateDiagramParts extends CreateRecord
{
    protected static string $resource = DiagramPartsResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        // Process the repeater data to create multiple records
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
}
