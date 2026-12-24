<?php

namespace App\Http\Controllers;

use App\Services\DashboardSummaryService;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(DashboardSummaryService $summary): View
    {
        $user = request()->user();
        $data = $summary->forUser($user);

        return view('dashboard', [
            ...$data,
            'greeting' => Carbon::now()->hour < 12
                ? 'Good morning'
                : (Carbon::now()->hour < 18 ? 'Good afternoon' : 'Good evening'),
        ]);
    }
}
