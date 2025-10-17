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
        Schema::create('casinos', function (Blueprint $table) {
            $table->id();

            $table
                ->string('logo')
                ->nullable();

            $table
                ->string('photo')
                ->nullable();

            $table
                ->boolean('is_blacklisted')
                ->default(false);

            $table
                ->decimal('min_deposit', 10, 2)
                ->nullable();

            $table
                ->integer('wagering')
                ->nullable();

            $table
                ->decimal('rating_editors', 3, 2)
                ->nullable();

            $table
                ->decimal('rating_speed', 3, 2)
                ->nullable();

            $table
                ->decimal('rating_reliability', 3, 2)
                ->nullable();

            $table
                ->boolean('bount_bonuses')
                ->default(false);

            $table
                ->boolean('for_highrollers')
                ->default(false);

            $table
                ->boolean('mobile_version')
                ->default(false);

            $table
                ->boolean('affiliate_program')
                ->default(false);

            $table
                ->decimal('payout_min', 10, 2)
                ->nullable();

            $table
                ->decimal('payout_max', 10, 2)
                ->nullable();

            $table
                ->decimal('min_withdrawal', 10, 2)
                ->nullable();

            $table
                ->decimal('max_withdrawal', 10, 2)
                ->nullable();

            $table
                ->decimal('win_rate', 5, 2)
                ->nullable();

            $table
                ->string('games_number')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('casinos');
    }
};
