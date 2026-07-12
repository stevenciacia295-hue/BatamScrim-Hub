<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Registration extends Model
{
    protected $fillable = [
        'scrim_id',
        'team_id',
        'match_score',
        'proof_screenshot',
        'status',
    ];

    public function scrim(): BelongsTo
    {
        return $this->belongsTo(Scrim::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }
}
