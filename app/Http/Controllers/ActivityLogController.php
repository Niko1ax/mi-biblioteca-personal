<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $totalActivities = $user->activityLogs()->count();

        $createdBooks = $user->activityLogs()
            ->where('action', 'book_created')
            ->count();

        $updatedBooks = $user->activityLogs()
            ->whereIn('action', [
                'book_updated',
                'status_changed',
                'rating_changed',
            ])
            ->count();

        $activities = $user->activityLogs()
            ->latest()
            ->orderByDesc('id')
            ->paginate(15);

        return view('activity.index', compact(
            'activities',
            'totalActivities',
            'createdBooks',
            'updatedBooks'
        ));
    }
}