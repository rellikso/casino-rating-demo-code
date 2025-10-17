<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliate_program_payment_system', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affiliate_program_id')->constrained()->cascadeOnDelete();
            $table->foreignId('payment_system_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliate_program_payment_system');
    }
};
