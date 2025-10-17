<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            LanguageSeeder::class,
            BlacklistingReasonsSeeder::class,
            FooterBlockTypesSeeder::class,
            FooterBlocksSeeder::class,
            DiagramPartsSeeder::class,
            FrequentlyAskedQuestionsSeeder::class,
            SocialLinkSeeder::class,
            BannerPositionsSeeder::class,
            BannersSeeder::class,
            BadgesSeeder::class,
            BonusTypeSeeder::class,
            GameTypeSeeder::class,
            CurrencySeeder::class,
            ProSeeder::class,
            ContraSeeder::class,
            PlatformSeeder::class,
        ]);
    }
}
