<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['player_id', 'skill_assessment_id', 'strength_skill', 'weakness_skill', 'summary', 'recommended_drills', 'weekly_plan'])]
class AiRecommendation extends Model
{
    protected function casts(): array
    {
        return [
            'recommended_drills' => 'array',
            'weekly_plan' => 'array',
        ];
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(User::class, 'player_id');
    }

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(SkillAssessment::class, 'skill_assessment_id');
    }
}
