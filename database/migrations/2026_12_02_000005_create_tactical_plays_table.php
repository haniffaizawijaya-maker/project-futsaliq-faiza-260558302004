<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tactical_plays', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('category');
            $table->string('difficulty')->default('Intermediate');
            $table->string('target_position')->default('Semua Posisi');
            $table->string('objective');
            $table->text('overview');
            $table->json('objectives');
            $table->json('advantages');
            $table->json('disadvantages');
            $table->text('when_to_use');
            $table->json('common_mistakes');
            $table->json('coaching_instructions');
            $table->json('recommended_drills');
            $table->json('steps');
            $table->json('frames');
            $table->json('arrows');
            $table->timestamps();
        });

        Schema::table('training_schedules', function (Blueprint $table) {
            $table->foreignId('tactical_play_id')->nullable()->after('training_program_id')->constrained('tactical_plays')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('training_schedules', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tactical_play_id');
        });

        Schema::dropIfExists('tactical_plays');
    }
};
