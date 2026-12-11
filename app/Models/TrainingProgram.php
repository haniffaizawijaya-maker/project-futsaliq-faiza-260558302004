<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['coach_id', 'title', 'category', 'difficulty', 'duration_minutes', 'description', 'drills'])]
class TrainingProgram extends Model
{
    protected function casts(): array
    {
        return [
            'drills' => 'array',
        ];
    }

    public function coach(): BelongsTo
    {
        return $this->belongsTo(User::class, 'coach_id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(TrainingSchedule::class);
    }
}
