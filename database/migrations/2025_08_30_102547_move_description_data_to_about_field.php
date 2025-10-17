<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Move data from description to about field
        DB::table('casino_translations')->update([
            'about' => DB::raw('description'),
        ]);

        // Drop the old description column
        Schema::table('casino_translations', function ($table) {
            $table->dropColumn('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add the description column back
        Schema::table('casino_translations', function ($table) {
            $table->text('description')->nullable();
        });

        // Move data from about back to description field
        DB::table('casino_translations')->update([
            'description' => DB::raw('about'),
        ]);
    }
};
