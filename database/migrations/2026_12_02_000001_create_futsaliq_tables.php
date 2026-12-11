<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('player')->after('email');
            $table->string('phone')->nullable()->after('role');
            $table->boolean('is_active')->default(true)->after('phone');
        });

        Schema::create('player_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('position')->default('Flank');
            $table->unsignedInteger('jersey_number')->default(10);
            $table->string('preferred_foot')->default('Kanan');
            $table->unsignedInteger('height_cm')->default(172);
            $table->unsignedInteger('weight_kg')->default(65);
            $table->unsignedInteger('age')->default(21);
            $table->string('team_name')->default('FUTSALIQ United');
            $table->text('bio')->nullable();
            $table->timestamps();
        });

        Schema::create('skill_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assessed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('assessed_at');
            $table->unsignedInteger('passing');
            $table->unsignedInteger('shooting');
            $table->unsignedInteger('dribbling');
            $table->unsignedInteger('speed');
            $table->unsignedInteger('stamina');
            $table->unsignedInteger('ball_control');
            $table->unsignedInteger('overall_score');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('training_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coach_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('category');
            $table->string('difficulty')->default('Intermediate');
            $table->unsignedInteger('duration_minutes')->default(60);
            $table->text('description');
            $table->json('drills')->nullable();
            $table->timestamps();
        });

        Schema::create('training_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_program_id')->nullable()->constrained('training_programs')->nullOnDelete();
            $table->foreignId('coach_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->dateTime('scheduled_at');
            $table->string('location')->default('Lapangan Futsal Arena A');
            $table->string('status')->default('upcoming');
            $table->string('target_position')->default('Semua Posisi');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('ai_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('skill_assessment_id')->nullable()->constrained('skill_assessments')->nullOnDelete();
            $table->string('strength_skill');
            $table->string('weakness_skill');
            $table->text('summary');
            $table->json('recommended_drills');
            $table->json('weekly_plan');
            $table->timestamps();
        });

        Schema::create('ai_conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role');
            $table->text('message');
            $table->timestamps();
        });

        Schema::create('match_records', function (Blueprint $table) {
            $table->id();
            $table->string('team_name')->default('FUTSALIQ United');
            $table->string('opponent_name');
            $table->date('match_date');
            $table->unsignedInteger('goals_for');
            $table->unsignedInteger('goals_against');
            $table->string('result');
            $table->unsignedInteger('possession_pct')->default(55);
            $table->unsignedInteger('shots_on_target')->default(10);
            $table->unsignedInteger('pass_accuracy_pct')->default(80);
            $table->timestamps();
        });

        Schema::create('app_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('message');
            $table->string('type')->default('info');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_notifications');
        Schema::dropIfExists('match_records');
        Schema::dropIfExists('ai_conversations');
        Schema::dropIfExists('ai_recommendations');
        Schema::dropIfExists('training_schedules');
        Schema::dropIfExists('training_programs');
        Schema::dropIfExists('skill_assessments');
        Schema::dropIfExists('player_profiles');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'is_active']);
        });
    }
};
