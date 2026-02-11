<?php

namespace App\Services;

use App\Models\Battle;
use App\Models\CategoryEntry;
use App\Models\User;

class BattleService
{
    public function __construct(
        protected ScoringService $scoringService,
    ) {}

    public function getMatchup(string $type, ?int $categoryId, int $voterId): array
    {
        if ($type === 'profile') {
            $users = User::where('id', '!=', $voterId)
                ->inRandomOrder()
                ->limit(2)
                ->get();

            if ($users->count() < 2) {
                return [];
            }

            $battle = Battle::create([
                'voter_id' => $voterId,
                'user_a_id' => $users[0]->id,
                'user_b_id' => $users[1]->id,
                'battle_type' => 'profile',
            ]);

            return [
                'battle' => $battle,
                'contestants' => [
                    $users[0]->load('images'),
                    $users[1]->load('images'),
                ],
            ];
        }

        $entries = CategoryEntry::where('category_id', $categoryId)
            ->where('user_id', '!=', $voterId)
            ->inRandomOrder()
            ->limit(2)
            ->get();

        if ($entries->count() < 2) {
            return [];
        }

        $battle = Battle::create([
            'category_id' => $categoryId,
            'voter_id' => $voterId,
            'entry_a_id' => $entries[0]->id,
            'entry_b_id' => $entries[1]->id,
            'user_a_id' => $entries[0]->user_id,
            'user_b_id' => $entries[1]->user_id,
            'battle_type' => 'category',
        ]);

        return [
            'battle' => $battle,
            'contestants' => [
                $entries[0]->load('user'),
                $entries[1]->load('user'),
            ],
        ];
    }

    public function recordVote(Battle $battle, int $winnerId, string $type): array
    {
        $voter = User::findOrFail($battle->voter_id);

        if ($type === 'profile') {
            $winnerUser = User::findOrFail($winnerId);
            $battle->update([
                'winner_user_id' => $winnerId,
                'voted_at' => now(),
            ]);

            $this->scoringService->awardBattleWin($winnerUser, null, $battle);
        } else {
            $winnerEntry = CategoryEntry::findOrFail($winnerId);
            $winnerEntry->increment('battle_count');

            $loserEntryId = $battle->entry_a_id === $winnerId ? $battle->entry_b_id : $battle->entry_a_id;
            if ($loserEntryId) {
                CategoryEntry::where('id', $loserEntryId)->increment('battle_count');
            }

            $battle->update([
                'winner_entry_id' => $winnerId,
                'winner_user_id' => $winnerEntry->user_id,
                'voted_at' => now(),
            ]);

            $this->scoringService->awardBattleWin(
                User::findOrFail($winnerEntry->user_id),
                $winnerEntry,
                $battle
            );
        }

        $this->scoringService->awardBattleVote($voter, $battle);
        $levelChanged = $this->scoringService->recalculateLevel($voter);

        return [
            'score_deltas' => [
                'voter_score' => 2,
                'voter_xp' => 2,
                'winner_score' => 10,
                'winner_xp' => 10,
            ],
            'level_changed' => $levelChanged,
        ];
    }
}
