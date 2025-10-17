<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliate_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('casino_id')->constrained()->cascadeOnDelete();
            $table->string('logo')->nullable();
            $table->boolean('negative_balance')->default(false);
            $table->decimal('rating_overall', 3, 2)->nullable();
            $table->decimal('rating_reliability', 3, 2)->nullable();
            $table->decimal('rating_profitability', 3, 2)->nullable();
            $table->decimal('rating_support', 3, 2)->nullable();
            $table->decimal('rating_promotional_tools', 3, 2)->nullable();
            $table->integer('year_of_creation')->nullable();
            $table->boolean('promo_materials')->default(false);
            $table->boolean('lead_generation_tracking')->default(false);
            $table->boolean('deps_stat')->default(false);
            $table->integer('min_withdrawal')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliate_programs');
    }
};
