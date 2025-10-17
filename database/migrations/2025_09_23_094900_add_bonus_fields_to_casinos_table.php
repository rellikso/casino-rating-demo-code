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
        Schema::table('casinos', function (Blueprint $table) {
            $table->string('shadow_color')->nullable()->after('name');
        });

        Schema::table('casino_translations', function (Blueprint $table) {
            $table->string('bonus_title')->nullable()->after('bonuses');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('casino_translations', function (Blueprint $table) {
            $table->dropColumn('bonus_title');
        });

        Schema::table('casinos', function (Blueprint $table) {
            $table->dropColumn('shadow_color');
        });
    }
};
