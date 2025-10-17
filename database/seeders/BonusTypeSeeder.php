<?php

namespace Database\Seeders;

use App\Models\BonusType;
use App\Models\BonusTypeTranslation;
use Illuminate\Database\Seeder;

class BonusTypeSeeder extends Seeder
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
        $bonusTypes = [
            [
                'sort_order' => 1,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Welcome',
                    ],
                    'ru' => [
                        'name' => 'Добро пожаловать',
                    ],
                    'tr' => [
                        'name' => 'Hoş Geldin',
                    ],
                ],
            ],
            [
                'sort_order' => 2,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Exclusive',
                    ],
                    'ru' => [
                        'name' => 'Эксклюзивный',
                    ],
                    'tr' => [
                        'name' => 'Özel',
                    ],
                ],
            ],
            [
                'sort_order' => 3,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'For Newbies',
                    ],
                    'ru' => [
                        'name' => 'Для новичков',
                    ],
                    'tr' => [
                        'name' => 'Yeni Başlayanlar İçin',
                    ],
                ],
            ],
            [
                'sort_order' => 4,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Free spins',
                    ],
                    'ru' => [
                        'name' => 'Бесплатные вращения',
                    ],
                    'tr' => [
                        'name' => 'Ücretsiz Dönüşler',
                    ],
                ],
            ],
        ];

        foreach ($bonusTypes as $bonusTypeData) {
            // Get the English name to generate system name
            $englishName = $bonusTypeData['translations']['en']['name'] ?? '';
            $systemName = $englishName ? $this->generateSystemName($englishName) : null;

            // Try to find existing record by system name
            $bonusType = $systemName ? BonusType::where('system_name', $systemName)->first() : null;

            // If not found, try to find the record by matching English translation
            if ($bonusType) {
                // Update existing record
                $bonusType->update([
                    'system_name' => $systemName,
                    'sort_order' => $bonusTypeData['sort_order'],
                    'active' => $bonusTypeData['active'],
                ]);
            } else {
                // If no existing record by system name, try to find the record by matching English translation
                $bonusType = $englishName ? BonusType::whereHas('translations', function ($query) use ($bonusTypeData) {
                    $query->where('locale', 'en')->where('name', $bonusTypeData['translations']['en']['name']);
                })->first() : null;

                if ($bonusType) {
                    // Update existing record
                    $bonusType->update([
                        'system_name' => $systemName,
                        'sort_order' => $bonusTypeData['sort_order'],
                        'active' => $bonusTypeData['active'],
                    ]);
                } else {
                    // Create new record
                    $bonusType = BonusType::create([
                        'system_name' => $systemName,
                        'sort_order' => $bonusTypeData['sort_order'],
                        'active' => $bonusTypeData['active'],
                    ]);
                }
            }

            // Handle translations
            foreach ($bonusTypeData['translations'] as $locale => $translationData) {
                // Check if translation already exists
                $existingTranslation = $bonusType->translations()->where('locale', $locale)->first();

                if ($existingTranslation) {
                    // Update existing translation
                    $existingTranslation->update([
                        'name' => $translationData['name'],
                    ]);
                } else {
                    // Create new translation
                    BonusTypeTranslation::create([
                        'bonus_type_id' => $bonusType->id,
                        'locale' => $locale,
                        'name' => $translationData['name'],
                    ]);
                }
            }
        }
    }
}
