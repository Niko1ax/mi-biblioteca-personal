<?php

namespace App\Http\Controllers;

use App\Models\ReadingGoal;
use App\Http\Requests\StoreReadingGoalRequest;
use App\Http\Requests\UpdateReadingGoalRequest;
use App\Services\ReadingGoalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReadingGoalController extends Controller
{
    public function index(
        Request $request,
        ReadingGoalService $service
    ) {
        Gate::authorize('viewAny', ReadingGoal::class);

        $goals = $request->user()
            ->readingGoals()
            ->latest()
            ->orderByDesc('id')
            ->get();

        foreach ($goals as $goal) {
            $goal->progress = $service->getProgress($goal);
        }

        $totalGoals = $goals->count();

        $activeGoals = $goals->filter(
            fn ($goal) => $goal->progress['status'] === 'active'
        )->count();

        $completedGoals = $goals->filter(
            fn ($goal) => $goal->progress['status'] === 'completed'
        )->count();

        $expiredGoals = $goals->filter(
            fn ($goal) => $goal->progress['status'] === 'expired'
        )->count();

        return view('goals.index', compact(
            'goals',
            'totalGoals',
            'activeGoals',
            'completedGoals',
            'expiredGoals'
        ));
    }

    public function create()
    {
        Gate::authorize('create', ReadingGoal::class);

        return view('goals.create');
    }

    public function store(StoreReadingGoalRequest $request)
    {
        $request->user()
            ->readingGoals()
            ->create($request->validated());

        return redirect()
            ->route('reading-goals.index')
            ->with('success', 'El objetivo fue creado correctamente.');
    }

    public function show(
        ReadingGoal $readingGoal,
        ReadingGoalService $service
    ) {
        Gate::authorize('view', $readingGoal);

        $progress = $service->getProgress($readingGoal);

        return view('goals.show', [
            'goal' => $readingGoal,
            'progress' => $progress,
        ]);
    }

    public function edit(ReadingGoal $readingGoal)
    {
        Gate::authorize('update', $readingGoal);

        return view('goals.edit', [
            'goal' => $readingGoal,
        ]);
    }

    public function update(
        UpdateReadingGoalRequest $request,
        ReadingGoal $readingGoal
    ) {
        $readingGoal->update($request->validated());

        return redirect()
            ->route('reading-goals.index')
            ->with('success', 'El objetivo fue actualizado correctamente.');
    }

    public function destroy(ReadingGoal $readingGoal)
    {
        Gate::authorize('delete', $readingGoal);

        $readingGoal->delete();

        return redirect()
            ->route('reading-goals.index')
            ->with('success', 'El objetivo fue eliminado correctamente.');
    }
}