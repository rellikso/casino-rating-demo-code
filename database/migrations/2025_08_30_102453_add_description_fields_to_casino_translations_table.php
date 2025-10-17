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
        Schema::table('casino_translations', function (Blueprint $table) {
            $table->text('about')->nullable()->after('description');
            $table->text('payments')->nullable()->after('about');
            $table->text('withdrawals')->nullable()->after('payments');
            $table->text('bonuses')->nullable()->after('withdrawals');
            $table->text('games')->nullable()->after('bonuses');
            $table->text('customer_support')->nullable()->after('games');
            // Make the old description field nullable
            $table->text('description')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('casino_translations', function (Blueprint $table) {
            $table->dropColumn(['about', 'payments', 'withdrawals', 'bonuses', 'games', 'customer_support']);
        });
    }
};
