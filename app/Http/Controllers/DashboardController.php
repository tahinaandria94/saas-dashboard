<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Subscription;
use App\Services\SubscriptionStats;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(
        Request $request,
        SubscriptionStats $subscriptionStats
    ) {
        $planId = $request->integer('plan_id');
        $days = $request->integer('days');

        // Récupération des statistiques centralisées
        $stats = $subscriptionStats->getStats($planId, $days);

        // Requête pour les 10 derniers abonnements
        $base = Subscription::query()
            ->when($planId > 0, fn ($q) =>
                $q->where('subscriptions.plan_id', $planId)
            )
            ->when($days > 0, fn ($q) =>
                $q->where(
                    'subscriptions.started_at',
                    '>=',
                    now()->subDays($days)
                )
            );

        $latest = (clone $base)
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
