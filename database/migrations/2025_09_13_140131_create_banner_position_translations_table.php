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
        Schema::create('banner_position_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('position_id')
                ->constrained('banner_positions')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table
                ->string('locale')
                ->index();

            $table->string('name');
            $table->timestamps();

            $table->unique(['position_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banner_position_translations');
    }
};
