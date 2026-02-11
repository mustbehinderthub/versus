<?php

namespace App\Services;

use App\Models\Battle;
use App\Models\CategoryEntry;
use App\Models\ScoreEvent;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ScoringService
{
    public function calculateLevel(int $totalXp): int
    {
        $level = 1;
        while ($this->xpForLevel($level + 1) <= $totalXp) {
            $level++;
        }
        return $level;
    }

    public function xpForLevel(int $level): int
    {
        return (int) floor(2100 * (pow(1.05, $level) - 1));
    }

    public function awardBattleWin(User $user, ?CategoryEntry $entry, Battle $battle): ScoreEvent
    {
        return DB::transaction(function () use ($user, $entry, $battle) {
            $scoreDelta = 10;
            $xpDelta = 10;

            $event = ScoreEvent::create([
                'user_id' => $user->id,
                'category_entry_id' => $entry?->id,
                'battle_id' => $battle->id,
                'event_type' => $entry ? 'battle_won' : 'profile_won',
                'score_delta' => $scoreDelta,
                'xp_delta' => $xpDelta,
            ]);

            $user->increment('total_score', $scoreDelta);
            $user->increment('total_xp', $xpDelta);

            if ($entry) {
                $entry->increment('score', $scoreDelta);
                $entry->increment('xp', $xpDelta);
                $entry->increment('win_count');
            }

            return $event;
        });
    }

    public function awardBattleVote(User $user, Battle $battle): ScoreEvent
    {
        return DB::transaction(function () use ($user, $battle) {
            $scoreDelta = 2;
            $xpDelta = 2;

            $event = ScoreEvent::create([
                'user_id' => $user->id,
                'battle_id' => $battle->id,
                'event_type' => $battle->battle_type === 'category' ? 'battle_voted' : 'profile_voted',
                'score_delta' => $scoreDelta,
                'xp_delta' => $xpDelta,
            ]);

            $user->increment('total_score', $scoreDelta);
            $user->increment('total_xp', $xpDelta);

            return $event;
        });
    }

    public function recalculateLevel(User $user): bool
    {
        $user->refresh();
        $newLevel = $this->calculateLevel($user->total_xp);

        if ($newLevel !== $user->level) {
            $user->update(['level' => $newLevel]);
            return true;
        }

        return false;
    }
}
