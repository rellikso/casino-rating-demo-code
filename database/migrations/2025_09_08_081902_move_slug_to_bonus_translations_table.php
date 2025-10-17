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
        Schema::table('bonus_translations', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('description');
        });

        Schema::table('bonuses', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bonuses', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('expires_at');
        });

        Schema::table('bonus_translations', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
