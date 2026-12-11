<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['team_name', 'opponent_name', 'match_date', 'goals_for', 'goals_against', 'result', 'possession_pct', 'shots_on_target', 'pass_accuracy_pct'])]
class MatchRecord extends Model
{
    protected function casts(): array
    {
        return [
            'match_date' => 'date',
        ];
    }
}
