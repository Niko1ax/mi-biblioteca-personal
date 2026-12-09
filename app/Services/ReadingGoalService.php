<?php

namespace App\Services;

use App\Models\Book;
use App\Models\ReadingGoal;
use Carbon\CarbonImmutable;

class ReadingGoalService
{
    public function getProgress(ReadingGoal $goal): array
    {
        $timezone = 'America/Argentina/Buenos_Aires';

        $today = CarbonImmutable::today($timezone);

        $startDate = CarbonImmutable::parse(
            $goal->start_date->toDateString(),
            $timezone
        )->startOfDay();

        $endDate = CarbonImmutable::parse(
            $goal->end_date->toDateString(),
            $timezone
        )->endOfDay();

        $readBooks = Book::query()
            ->where('user_id', $goal->user_id)
            ->where('status', Book::STATUS_READ)
            ->whereNotNull('read_at')
            ->whereBetween('read_at', [
                $startDate->utc(),
                $endDate->utc(),
            ])
            ->count();

        $targetBooks = $goal->target_books;

        $remainingBooks = max(
            0,
            $targetBooks - $readBooks
        );

        $percentage = $targetBooks > 0
            ? min(100, round(($readBooks / $targetBooks) * 100, 1))
            : 0;

        if ($today->lt($startDate)) {

            $status = 'scheduled';

        } elseif ($readBooks >= $targetBooks) {

            $status = 'completed';

        } elseif ($today->gt($endDate)) {

            $status = 'expired';

        } else {

            $status = 'active';

        }

        return [
            'targetBooks' => $targetBooks,
            'readBooks' => $readBooks,
            'remainingBooks' => $remainingBooks,
            'percentage' => $percentage,
            'status' => $status,
        ];
    }
}