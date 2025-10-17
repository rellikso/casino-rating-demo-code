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
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('position_id')
                ->constrained('banner_positions')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('casino_id')
                ->constrained('casinos')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->string('image');
            $table->dateTime('expires_at')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
