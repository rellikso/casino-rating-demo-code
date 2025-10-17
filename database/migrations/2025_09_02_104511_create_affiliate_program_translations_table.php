<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliate_program_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affiliate_program_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('locale')->index();
            $table->string('name');
            $table->string('slug');
            $table->text('about_description')->nullable();
            $table->text('commission_description')->nullable();
            $table->text('tools_description')->nullable();
            $table->text('referral_description')->nullable();
            $table->text('payouts_description')->nullable();
            $table->string('payment_term')->nullable();
            $table->string('reporting_period')->nullable();
            $table->string('hold')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliate_program_translations');
    }
};
