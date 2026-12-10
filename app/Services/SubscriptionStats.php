<?php

namespace App\Services;

use App\Models\Subscription;

class SubscriptionStats
{
    public function getStats(int $planId = 0, int $days = 0): array
    {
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

        $monthly = (clone $base)
            ->selectRaw(
                "DATE_FORMAT(started_at, '%Y-%m') as month, COUNT(*) as total"
            )
            ->groupBy('month')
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
