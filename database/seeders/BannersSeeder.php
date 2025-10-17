<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\BannerPosition;
use App\Models\BannerTranslation;
use App\Models\Casino;
use Illuminate\Database\Seeder;

class BannersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get some banner positions
        $headerPosition = BannerPosition::where('slug', 'header')->first();
        $sidebarPosition = BannerPosition::where('slug', 'sidebar')->first();

        // Get some casinos
        $casinos = Casino::limit(2)->get();

        if ($headerPosition && $sidebarPosition && $casinos->count() >= 2) {
            // Create first banner
            $banner1 = Banner::create([
                'position_id' => $headerPosition->id,
                'casino_id' => $casinos[0]->id,
                'image' => 'header-banner-1.jpg',
                'expires_at' => now()->addDays(30),
                'active' => true,
            ]);

            // Create translations for first banner
            BannerTranslation::create([
                'banner_id' => $banner1->id,
                'locale' => 'en',
                'text' => '<h2>Special Offer!</h2><p>Get 100% bonus on your first deposit!</p>',
            ]);

            BannerTranslation::create([
                'banner_id' => $banner1->id,
                'locale' => 'tr',
                'text' => '<h2>Özel Teklif!</h2><p>İlk yatırımınızda %100 bonus kazanın!</p>',
            ]);

            BannerTranslation::create([
                'banner_id' => $banner1->id,
                'locale' => 'ru',
                'text' => '<h2>Специальное предложение!</h2><p>Получите 100% бонус на первый депозит!</p>',
            ]);

            // Create second banner
            $banner2 = Banner::create([
                'position_id' => $sidebarPosition->id,
                'casino_id' => $casinos[1]->id,
                'image' => 'sidebar-banner-1.jpg',
                'expires_at' => now()->addDays(7),
                'active' => true,
            ]);

            // Create translations for second banner
            BannerTranslation::create([
                'banner_id' => $banner2->id,
                'locale' => 'en',
                'text' => '<h3>Weekly Tournament</h3><p>Join our weekly poker tournament with $10,000 prize pool!</p>',
            ]);

            BannerTranslation::create([
                'banner_id' => $banner2->id,
                'locale' => 'tr',
                'text' => '<h3>Haftalık Turnuva</h3><p>Haftalık poker turnuvamıza 10.000$ ödül havuzuyla katılın!</p>',
            ]);

            BannerTranslation::create([
                'banner_id' => $banner2->id,
                'locale' => 'ru',
                'text' => '<h3>Еженедельный турнир</h3><p>Присоединяйтесь к нашему еженедельному турниру по покеру с призовым фондом $10,000!</p>',
            ]);
        }
    }
}
