<?php

namespace App\Services;

use App\Models\CategoryEntry;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LeaderboardService
{
    public function getGlobalLeaderboard(int $limit = 50, int $offset = 0): Collection
    {
        return User::orderByDesc('total_score')
            ->offset($offset)
            ->limit($limit)
            ->get()
            ->map(function (User $user, int $index) use ($offset) {
                $user->rank = $offset + $index + 1;
                return $user;
            });
    }

    public function getCategoryLeaderboard(int $categoryId, int $limit = 50): Collection
    {
        return CategoryEntry::where('category_id', $categoryId)
            ->orderByDesc('score')
            ->with('user')
            ->limit($limit)
            ->get()
            ->map(function (CategoryEntry $entry, int $index) {
                $entry->rank = $index + 1;
                return $entry;
            });
    }

    public function getUserRank(int $userId): int
    {
        $user = User::findOrFail($userId);

        return User::where('total_score', '>', $user->total_score)->count() + 1;
    }
}
