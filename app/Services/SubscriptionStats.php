<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class SubscriptionStats
{
    public function __construct(private SubscriptionQuery $subscriptionQuery) {}

    public function getStats(int $planId = 0, int $days = 0): array
    {
        $base = $this->subscriptionQuery->filtered($planId, $days);

        $activeCount = (clone $base)
            ->where('subscriptions.status', 'active')
            ->count();

        $canceledCount = (clone $base)
            ->where('subscriptions.status', 'canceled')
            ->count();

        $total = $activeCount + $canceledCount;

        $churnRate = $total > 0
            ? round($canceledCount / $total * 100, 1)
            : 0;

        $mrr = (clone $base)
            ->where('subscriptions.status', 'active')
            ->join('plans', 'plans.id', '=', 'subscriptions.plan_id')
            ->sum('plans.price_cents') / 100;

        $monthExpression = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', subscriptions.started_at)"
            : "DATE_FORMAT(subscriptions.started_at, '%Y-%m')";

        $monthly = (clone $base)
            ->select([])
            ->selectRaw("$monthExpression as month, COUNT(*) as total")
            ->groupByRaw($monthExpression)
            ->orderBy('month')
            ->get();

        return [
            'activeCount' => $activeCount,
            'canceledCount' => $canceledCount,
            'churnRate' => $churnRate,
            'mrr' => $mrr,
            'chartLabels' => $monthly->pluck('month'),
            'chartData' => $monthly->pluck('total'),
        ];
    }
}
