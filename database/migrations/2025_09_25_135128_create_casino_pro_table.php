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
        Schema::create('casino_pro', function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId('pro_id')
                ->constrained('pros')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table
                ->foreignId('casino_id')
                ->constrained('casinos')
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
        Schema::dropIfExists('casino_pro');
    }
};
