<?php

namespace App\Http\Controllers;

use App\Models\Battle;
use App\Models\Category;
use App\Services\BattleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BattleController extends Controller
{
    public function __construct(
        protected BattleService $battleService,
    ) {}

    public function index(): Response
    {
        return Inertia::render('Battle/Index', [
            'categories' => Category::active()->withCount('entries')->orderBy('sort_order')->get(),
        ]);
    }

    public function show(Request $request): Response
    {
        $request->validate([
            'type' => 'required|in:profile,category',
            'category_id' => 'required_if:type,category|nullable|exists:categories,id',
        ]);

        $type = $request->input('type', 'profile');
        $categoryId = $request->input('category_id');
        $raw = $this->battleService->getMatchup($type, $categoryId, $request->user()->id);

        $matchup = [];
        if (!empty($raw)) {
            $matchup = [
                'battle' => $raw['battle'],
                'contestantA' => $raw['contestants'][0] ?? null,
                'contestantB' => $raw['contestants'][1] ?? null,
            ];
        }

        $category = $categoryId ? Category::find($categoryId) : null;

        return Inertia::render('Battle/Show', [
            'matchup' => $matchup,
            'battleType' => $type,
            'category' => $category,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'battle_id' => 'required|exists:battles,id',
            'winner_id' => 'required|integer',
        ]);

        $battle = Battle::findOrFail($request->input('battle_id'));

        if ($battle->voted_at !== null) {
            return back()->with('error', 'This battle has already been voted on.');
        }

        if ($battle->voter_id !== $request->user()->id) {
            return back()->with('error', 'Unauthorized.');
        }

        $winnerId = $request->input('winner_id');
        if ($battle->battle_type === 'profile') {
            if (!in_array($winnerId, [$battle->user_a_id, $battle->user_b_id])) {
                return back()->with('error', 'Invalid winner.');
            }
        } else {
            if (!in_array($winnerId, [$battle->entry_a_id, $battle->entry_b_id])) {
                return back()->with('error', 'Invalid winner.');
            }
        }

        $result = $this->battleService->recordVote(
            $battle,
            $request->input('winner_id'),
            $battle->battle_type
        );

        $params = ['type' => $battle->battle_type];
        if ($battle->category_id) {
            $params['category_id'] = $battle->category_id;
        }

        return redirect()->route('battle.show', $params)->with('flash', [
            'score_deltas' => $result['score_deltas'],
            'level_changed' => $result['level_changed'],
        ]);
    }
}
