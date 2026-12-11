<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tactical_plays', function (Blueprint $table) {
            $table->json('zones')->nullable()->after('arrows');
        });
    }

    public function down(): void
    {
        Schema::table('tactical_plays', function (Blueprint $table) {
            $table->dropColumn('zones');
        });
    }
};
