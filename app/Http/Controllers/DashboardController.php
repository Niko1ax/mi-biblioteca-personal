<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(
        Request $request,
        DashboardService $dashboardService
    ) {
        $statistics = $dashboardService->getStatistics(
            $request->user()
        );

        return view('dashboard.index', $statistics);
    }
}