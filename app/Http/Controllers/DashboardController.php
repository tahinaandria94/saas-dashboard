<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Services\SubscriptionQuery;
use App\Services\SubscriptionStats;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(
        Request $request,
        SubscriptionStats $subscriptionStats,
        SubscriptionQuery $subscriptionQuery
    ): View {
        $planId = $request->integer('plan_id');
        $days = $request->integer('days');

        $stats = $subscriptionStats->getStats($planId, $days);

        $latest = $subscriptionQuery->filtered($planId, $days)
            ->with('customer', 'plan')
            ->latest('started_at')
            ->take(10)
            ->get();

        $plans = Plan::orderBy('name')->get();

        return view('dashboard', array_merge(
            $stats,
            compact('latest', 'plans', 'planId', 'days')
        ));
    }
}
