<?php

namespace App\Http\Controllers;

use App\Services\LeaderboardService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(
        protected LeaderboardService $leaderboardService,
    ) {}

    public function index(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Dashboard', [
            'stats' => [
                'total_score' => $user->total_score,
                'total_xp' => $user->total_xp,
                'level' => $user->level,
                'rank' => $this->leaderboardService->getUserRank($user->id),
                'battles_voted' => $user->battles()->whereNotNull('voted_at')->count(),
                'entries_count' => $user->categoryEntries()->count(),
            ],
            'recentBattles' => $user->battles()
                ->with(['category', 'userA', 'userB'])
                ->whereNotNull('voted_at')
                ->latest('voted_at')
                ->limit(10)
                ->get(),
        ]);
    }
}
