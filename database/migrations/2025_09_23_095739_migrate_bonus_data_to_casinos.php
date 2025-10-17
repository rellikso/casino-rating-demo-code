<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Move bonus titles to casino translations
        $bonusTranslations = DB::table('bonus_translations')->get();

        foreach ($bonusTranslations as $bonusTranslation) {
            // Get the casino_id from the bonus
            $bonus = DB::table('bonuses')->where('id', $bonusTranslation->bonus_id)->first();

            if ($bonus && $bonus->casino_id) {
                // Update the casino translation with the bonus title
                DB::table('casino_translations')
                    ->where('casino_id', $bonus->casino_id)
                    ->where('locale', $bonusTranslation->locale)
                    ->update(['bonus_title' => $bonusTranslation->title]);
            }
        }

        // Move shadow_color from bonuses to casinos (if bonus has a casino_id)
        $bonuses = DB::table('bonuses')->whereNotNull('shadow_color')->whereNotNull('casino_id')->get();

        foreach ($bonuses as $bonus) {
            // Update the casino with the shadow_color from the bonus
            DB::table('casinos')
                ->where('id', $bonus->casino_id)
                ->update(['shadow_color' => $bonus->shadow_color]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Move bonus titles back from casino translations to bonus translations
        $casinoTranslations = DB::table('casino_translations')->whereNotNull('bonus_title')->get();

        foreach ($casinoTranslations as $casinoTranslation) {
            // Get all bonuses for this casino
            $bonuses = DB::table('bonuses')->where('casino_id', $casinoTranslation->casino_id)->get();

            foreach ($bonuses as $bonus) {
                // Update the bonus translation with the bonus_title from casino
                DB::table('bonus_translations')
                    ->where('bonus_id', $bonus->id)
                    ->where('locale', $casinoTranslation->locale)
                    ->update(['title' => $casinoTranslation->bonus_title]);
            }
        }

        // Move shadow_color back from casinos to bonuses
        $casinos = DB::table('casinos')->whereNotNull('shadow_color')->get();

        foreach ($casinos as $casino) {
            // Get all bonuses for this casino
            $bonuses = DB::table('bonuses')->where('casino_id', $casino->id)->get();

            foreach ($bonuses as $bonus) {
                // Update the bonus with the shadow_color from the casino
                DB::table('bonuses')
                    ->where('id', $bonus->id)
                    ->update(['shadow_color' => $casino->shadow_color]);
            }
        }

        // Clear the bonus_title and shadow_color fields in casinos
        DB::table('casino_translations')->update(['bonus_title' => null]);
        DB::table('casinos')->update(['shadow_color' => null]);
    }
};
