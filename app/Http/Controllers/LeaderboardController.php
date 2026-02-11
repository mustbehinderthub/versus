<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\LeaderboardService;
use Inertia\Inertia;
use Inertia\Response;

class LeaderboardController extends Controller
{
    public function __construct(
        protected LeaderboardService $leaderboardService,
    ) {}

    public function global(): Response
    {
        return Inertia::render('Leaderboard/Global', [
            'leaderboard' => $this->leaderboardService->getGlobalLeaderboard(),
        ]);
    }

    public function category(Category $category): Response
    {
        return Inertia::render('Leaderboard/Category', [
            'category' => $category,
            'leaderboard' => $this->leaderboardService->getCategoryLeaderboard($category->id),
        ]);
    }
}
