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
        Schema::create('casino_translations', function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId('casino_id')
                ->constrained('casinos', 'id', 'casino_translations_casino_id_foreign')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string('locale'); // 'ru', 'en', 'tr'
            $table->string('name');

            $table->string('slug');

            $table
                ->text('description')
                ->nullable();

            $table->timestamps();

            $table->unique(['casino_id', 'locale', 'slug']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('casino_translations');
    }
};
