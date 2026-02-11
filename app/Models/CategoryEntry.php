<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CategoryEntry extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'image_url',
        'storage_path',
        'caption',
        'score',
        'xp',
        'battle_count',
        'win_count',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'xp' => 'integer',
            'battle_count' => 'integer',
            'win_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
