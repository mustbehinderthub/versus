<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScoreEvent extends Model
{
    protected $fillable = [
        'user_id',
        'category_entry_id',
        'battle_id',
        'event_type',
        'score_delta',
        'xp_delta',
    ];

    protected function casts(): array
    {
        return [
            'score_delta' => 'integer',
            'xp_delta' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function battle(): BelongsTo
    {
        return $this->belongsTo(Battle::class);
    }

    public function categoryEntry(): BelongsTo
    {
        return $this->belongsTo(CategoryEntry::class);
    }
}
