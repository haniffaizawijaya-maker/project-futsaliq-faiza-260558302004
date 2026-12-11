<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'team_id', 'pending_team_id', 'team_status', 'position', 'jersey_number', 'preferred_foot', 'height_cm', 'weight_kg', 'age', 'team_name', 'avatar_path', 'bio'])]
class PlayerProfile extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function pendingTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'pending_team_id');
    }

    public function isTeamPending(): bool
    {
        return $this->team_status === 'pending' && $this->pending_team_id !== null;
    }
}
