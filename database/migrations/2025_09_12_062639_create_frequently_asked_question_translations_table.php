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
        Schema::create('frequently_asked_question_translations', function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId('frequently_asked_question_id')
                ->constrained('frequently_asked_questions', 'id', 'faq_translations_faq_id_foreign')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string('locale');
            $table->text('question');
            $table->text('answer');
            $table->timestamps();

            $table->unique(['frequently_asked_question_id', 'locale'], 'faq_translations_faq_id_locale_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('frequently_asked_question_translations');
    }
};
