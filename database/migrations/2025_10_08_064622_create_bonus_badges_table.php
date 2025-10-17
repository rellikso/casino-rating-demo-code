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
        Schema::create('bonus_badges', function (Blueprint $table) {
            $table->id();

            $table
                ->boolean('active')
                ->default(true);

            $table->timestamps();
        });

        Schema::create('bonus_badge_bonus', function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId('bonus_badge_id')
                ->constrained('bonus_badges')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table
                ->foreignId('bonus_id')
                ->constrained('bonuses')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bonus_badge_bonus');
        Schema::dropIfExists('bonus_badges');
    }
};
