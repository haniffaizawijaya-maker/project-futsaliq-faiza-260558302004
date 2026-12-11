<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'slug', 'title', 'category', 'difficulty', 'target_position', 'objective',
    'overview', 'objectives', 'advantages', 'disadvantages', 'when_to_use',
    'common_mistakes', 'coaching_instructions', 'recommended_drills',
    'steps', 'frames', 'arrows', 'zones',
])]
class TacticalPlay extends Model
{
    protected function casts(): array
    {
        return [
            'objectives' => 'array',
            'advantages' => 'array',
            'disadvantages' => 'array',
            'common_mistakes' => 'array',
            'coaching_instructions' => 'array',
            'recommended_drills' => 'array',
            'steps' => 'array',
            'frames' => 'array',
            'arrows' => 'array',
            'zones' => 'array',
        ];
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(TrainingSchedule::class);
    }
}
