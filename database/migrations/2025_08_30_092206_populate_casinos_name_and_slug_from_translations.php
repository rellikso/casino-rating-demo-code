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
        // Populate the name and slug fields from English translations
        DB::table('casinos')->orderBy('id')->chunk(100, function ($casinos) {
            foreach ($casinos as $casino) {
                $translation = DB::table('casino_translations')
                    ->where('casino_id', $casino->id)
                    ->where('locale', 'en')
                    ->first();

                if ($translation && isset($translation->name) && isset($translation->slug)) {
                    DB::table('casinos')
                        ->where('id', $casino->id)
                        ->update([
                            'name' => $translation->name,
                            'slug' => $translation->slug,
                        ]);
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Clear the name and slug fields in casinos table
        DB::table('casinos')->update([
            'name' => '',
            'slug' => '',
        ]);
    }
};
