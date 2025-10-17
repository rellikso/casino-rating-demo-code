<?php

namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $languages = [
            ['iso3' => 'RUS'],
            ['iso3' => 'ENG'],
            ['iso3' => 'TUR'],
        ];

        foreach ($languages as $languageData) {
            Language::firstOrCreate(
                ['iso3' => $languageData['iso3']],
                $languageData
            );
        }
    }
}
