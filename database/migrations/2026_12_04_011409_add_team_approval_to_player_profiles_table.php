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
        Schema::table('player_profiles', function (Blueprint $table) {
            $table->foreignId('pending_team_id')->nullable()->after('team_id')->constrained('teams')->nullOnDelete();
            $table->string('team_status')->default('approved')->after('pending_team_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('player_profiles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pending_team_id');
            $table->dropColumn('team_status');
        });
    }
};
