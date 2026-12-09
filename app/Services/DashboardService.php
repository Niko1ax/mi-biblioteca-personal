<?php

namespace App\Services;

use App\Models\Book;
use App\Models\User;
use App\Models\Genre;

class DashboardService
{
    public function getStatistics(User $user): array
    {

        $totalBooks = $user->books()->count();

        $readBooks = $user->books()
            ->where('status', Book::STATUS_READ)
            ->count();

        $readingBooks = $user->books()
            ->where('status', Book::STATUS_READING)
            ->count();

        $pendingBooks = $user->books()
            ->where('status', Book::STATUS_PENDING)
            ->count();

        $abandonedBooks = $user->books()
            ->where('status', Book::STATUS_ABANDONED)
            ->count();

        $ratedBooks = $user->books()
            ->where('status', Book::STATUS_READ)
            ->whereNotNull('rating')
            ->count();

        $averageRating = $user->books()
            ->where('status', Book::STATUS_READ)
            ->whereNotNull('rating')
            ->avg('rating');


        $latestBooks = $user->books()
            ->with('genre')
            ->latest()
            ->orderByDesc('id')
            ->limit(5)
            ->get();


        $latestReadBooks = $user->books()
            ->with('genre')
            ->where('status', Book::STATUS_READ)
            ->whereNotNull('read_at')
            ->orderByDesc('read_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $topGenres = Genre::withCount([
            'books as total_books' => function ($query) use ($user) {
                $query->where('user_id', $user->id);
            }
        ])
            ->orderByDesc('total_books')
            ->orderBy('name')
            ->get()
            ->filter(fn ($genre) => $genre->total_books > 0)
            ->take(5)
            ->values();

        $topGenres->each(function ($genre) use ($totalBooks) {

            $genre->percentage = $totalBooks > 0
                ? round(($genre->total_books / $totalBooks) * 100, 1)
                : 0;

        });

        $readingGoalService = app(ReadingGoalService::class);

        $activeGoals = $user->readingGoals()
            ->orderBy('end_date')
            ->orderBy('id')
            ->get()
            ->map(function ($goal) use ($readingGoalService) {

                $goal->progress = $readingGoalService->getProgress($goal);

                return $goal;

            })
            ->filter(function ($goal) {

                return $goal->progress['status'] === 'active';

            })
            ->take(3)
            ->values();

        return [
            'totalBooks' => $totalBooks,
            'readBooks' => $readBooks,
            'readingBooks' => $readingBooks,
            'pendingBooks' => $pendingBooks,
            'abandonedBooks' => $abandonedBooks,
            'ratedBooks' => $ratedBooks,

            'averageRating' => $averageRating !== null
                ? round($averageRating, 1)
                : null,

            'latestBooks' => $latestBooks,
            'latestReadBooks' => $latestReadBooks,
            'topGenres' => $topGenres,
            'activeGoals' => $activeGoals,
        ];
    }
}