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
        Schema::create('footer_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('footer_block_type_id')->constrained('footer_block_types')->cascadeOnDelete();
            $table->string('icon')->nullable();
            $table->boolean('is_block_description')->default(false);
            $table->integer('sort_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('footer_blocks');
    }
};
