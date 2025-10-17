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
        Schema::table('casino_translations', function (Blueprint $table) {
            // Drop the foreign key constraint first
            $table->dropForeign('casino_translations_casino_id_foreign');

            // Then drop the unique index that includes slug
            $table->dropUnique('casino_translations_casino_id_locale_slug_unique');

            // Then drop the slug column
            $table->dropColumn('slug');

            // Add back the foreign key constraint
            $table->foreign('casino_id')
                ->references('id')
                ->on('casinos')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            // Add a new unique index without slug
            $table->unique(['casino_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('casino_translations', function (Blueprint $table) {
            // Drop the new unique index
            $table->dropUnique(['casino_id', 'locale']);

            // Drop the foreign key constraint
            $table->dropForeign(['casino_id']);
        });

        // Add the slug column back
        Schema::table('casino_translations', function (Blueprint $table) {
            $table->string('slug');
        });

        // Add back the foreign key constraint
        Schema::table('casino_translations', function (Blueprint $table) {
            $table->foreign('casino_id')
                ->references('id')
                ->on('casinos')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });

        // Recreate the unique index with slug
        Schema::table('casino_translations', function (Blueprint $table) {
            $table->unique(['casino_id', 'locale', 'slug'], 'casino_translations_casino_id_locale_slug_unique');
        });
    }
};
