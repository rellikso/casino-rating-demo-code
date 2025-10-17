<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('casino_bonus');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // We can't recreate the table here as we don't have the original structure
        // The original migration will handle this if needed
    }
};
