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
        Schema::table('bonuses', function (Blueprint $table) {
            $table->decimal('max_amount', 10, 2)->nullable()->after('promocode');
            $table->decimal('wagering', 5, 2)->nullable()->after('max_amount');
            $table->integer('freespins')->nullable()->after('wagering');
            $table->boolean('in_stories_presence')->default(false)->after('freespins');
            $table->integer('likes_count')->default(0)->after('in_stories_presence');
            $table->string('slug')->nullable()->after('likes_count');
            $table->timestamp('expires_at')->nullable()->after('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bonuses', function (Blueprint $table) {
            $table->dropColumn(['max_amount', 'wagering', 'freespins', 'in_stories_presence', 'likes_count', 'slug', 'expires_at']);
        });
    }
};
