<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'username',
        'avatar_url',
        'bio',
        'total_score',
        'total_xp',
        'level',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'total_score' => 'integer',
            'total_xp' => 'integer',
            'level' => 'integer',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(UserImage::class)->orderBy('sort_order');
    }

    public function categoryEntries(): HasMany
    {
        return $this->hasMany(CategoryEntry::class);
    }

    public function battles(): HasMany
    {
        return $this->hasMany(Battle::class, 'voter_id');
    }

    public function scoreEvents(): HasMany
    {
        return $this->hasMany(ScoreEvent::class);
    }
}
