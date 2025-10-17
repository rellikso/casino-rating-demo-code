<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('casino_similar_casino', function (Blueprint $table) {
            $table->id();
            $table->foreignId('casino_id')->constrained()->cascadeOnDelete();
            $table->foreignId('similar_casino_id')->constrained('casinos')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['casino_id', 'similar_casino_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('casino_similar_casino');
    }
};
