<?php

namespace Database\Seeders;

use App\Models\FooterBlockType;
use Illuminate\Database\Seeder;

class FooterBlockTypesSeeder extends Seeder
{
    /**
     * Generate a system name from English text
     */
    private function generateSystemName(string $text): string
    {
        // Convert to lowercase
        $text = strtolower($text);
        // Replace spaces and special characters with hyphens
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        // Remove leading and trailing hyphens
        $text = trim($text, '-');

        return $text;
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locales = config('languages');

        $data = [
            // Casino review criteria
            [
                [
                    'title' => 'Критерии обзора казино',
                ],
                [
                    'title' => 'Casino review criteria',
                ],
                [
                    'title' => 'Casino inceleme kriterleri',
                ],
            ],
            // Expert rating calculation
            [
                [
                    'title' => 'Расчет рейтинга экспертов',
                ],
                [
                    'title' => 'Expert rating calculation',
                ],
                [
                    'title' => 'Uzman puanı hesaplama',
                ],
            ],
            // The best casinos features
            [
                [
                    'title' => 'Лучшие особенности казино',
                ],
                [
                    'title' => 'The best casinos features',
                ],
                [
                    'title' => 'En iyi casino özellikleri',
                ],
            ],
            // Trust reviews reasons
            [
                [
                    'title' => 'Причины доверия к обзорам',
                ],
                [
                    'title' => 'Trust reviews reasons',
                ],
                [
                    'title' => 'İncelemelere güven nedenleri',
                ],
            ],
            // Casino choice criteria
            [
                [
                    'title' => 'Критерии выбора казино',
                ],
                [
                    'title' => 'Casino choice criteria',
                ],
                [
                    'title' => 'Casino seçme kriterleri',
                ],
            ],
        ];

        foreach ($data as $footerBlockTypeItem) {
            // Find the English name to generate the system name
            $englishName = '';
            $englishIndex = -1;
            foreach ($footerBlockTypeItem as $key => $item) {
                if (isset($locales[$key]) && $locales[$key] === 'en') {
                    $englishName = $item['title'];
                    $englishIndex = $key;
                    break;
                }
            }

            // Generate system name from English title
            $systemName = $englishName ? $this->generateSystemName($englishName) : null;

            // Try to find existing record by system name
            $footerBlockType = $systemName ? FooterBlockType::where('system_name', $systemName)->first() : null;

            // If no existing record by system name, try to find existing record by matching English translation
            if ($footerBlockType) {
                // If found, update existing record
                $footerBlockType->update(['system_name' => $systemName]);
            } else {
                // Try to find the record by matching the English translation
                if ($englishName) {
                    $footerBlockType = FooterBlockType::whereHas('translations', function ($query) use ($englishName) {
                        $query->where('locale', 'en')->where('title', $englishName);
                    })->first();
                }

                if ($footerBlockType) {
                    // Update existing record with system name
                    $footerBlockType->update(['system_name' => $systemName]);
                } else {
                    // Create new record
                    $footerBlockType = FooterBlockType::create(['system_name' => $systemName]);
                }
            }

            // Handle translations
            foreach ($footerBlockTypeItem as $key => $item) {
                $locale = $locales[$key];

                // Check if translation already exists
                $existingTranslation = $footerBlockType->translations()->where('locale', $locale)->first();

                if ($existingTranslation) {
                    // Update existing translation
                    $existingTranslation->update([
                        'title' => $item['title'],
                    ]);
                } else {
                    // Create new translation
                    $footerBlockType->translations()->create([
                        'locale' => $locale,
                        'title' => $item['title'],
                    ]);
                }
            }
        }
    }
}
