<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['player_id', 'assessed_by', 'assessed_at', 'passing', 'shooting', 'dribbling', 'speed', 'stamina', 'ball_control', 'overall_score', 'notes'])]
class SkillAssessment extends Model
{
    protected function casts(): array
    {
        return [
            'assessed_at' => 'date',
        ];
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(User::class, 'player_id');
    }

    public function assessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assessed_by');
    }
}
