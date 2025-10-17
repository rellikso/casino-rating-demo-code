<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bonuses', function (Blueprint $table) {
            $table->dropColumn('shadow_color');
        });

        Schema::table('bonus_translations', function (Blueprint $table) {
            $table->dropColumn('title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bonuses', function (Blueprint $table) {
            $table->string('shadow_color')->nullable()->after('story_image');
        });

        Schema::table('bonus_translations', function (Blueprint $table) {
            $table->string('title')->after('locale');
        });
    }
};
