<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SubscriptionStats;
use Illuminate\Http\Request;

class StatsController extends Controller
{
    public function index(
        Request $request,
        SubscriptionStats $subscriptionStats
    ) {
        $planId = $request->integer('plan_id');
        $days = $request->integer('days');

        $stats = $subscriptionStats->getStats($planId, $days);

        return response()->json($stats);
    }
}
