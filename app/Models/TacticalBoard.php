<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'formation', 'positions', 'opponent_positions', 'ball_position', 'tactical_lines'])]
class TacticalBoard extends Model
{
    protected function casts(): array
    {
        return [
            'positions' => 'array',
            'opponent_positions' => 'array',
            'ball_position' => 'array',
            'tactical_lines' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
