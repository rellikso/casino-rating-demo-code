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
        Schema::create('casino_blacklisting_reason', function (Blueprint $table) {
            $table->id();
            $table->foreignId('casino_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('blacklisting_reason_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->unique(['casino_id', 'blacklisting_reason_id'], 'casino_id_blacklisting_reason_id_unique');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('casino_blacklisting_reason');
    }
};
