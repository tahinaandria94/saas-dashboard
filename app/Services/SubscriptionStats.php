<?php

namespace App\Services;

use Illuminate\Support\Carbon;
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

        $monthlyRevenue = (clone $base)
            ->join('plans', 'plans.id', '=', 'subscriptions.plan_id')
            ->select([
                'subscriptions.started_at',
                'subscriptions.canceled_at',
                'subscriptions.status',
                'plans.price_cents',
            ])
            ->get();

        $monthLabels = $monthly->pluck('month');

        $monthlyMrr = $monthLabels->map(function (string $month) use ($monthlyRevenue): float {
            $monthEnd = Carbon::createFromFormat('Y-m', $month)->endOfMonth();

            return $monthlyRevenue
                ->filter(function ($subscription) use ($monthEnd): bool {
                    if ($subscription->started_at > $monthEnd) {
                        return false;
                    }

                    return $subscription->status === 'active'
                        || ($subscription->canceled_at !== null && $subscription->canceled_at > $monthEnd);
                })
                ->sum('price_cents') / 100;
        });

        $monthlyActive = $monthLabels->map(function (string $month) use ($monthlyRevenue): int {
            $monthEnd = Carbon::createFromFormat('Y-m', $month)->endOfMonth();

            return $monthlyRevenue
                ->filter(function ($subscription) use ($monthEnd): bool {
                    if ($subscription->started_at > $monthEnd) {
                        return false;
                    }

                    return $subscription->status === 'active'
                        || ($subscription->canceled_at !== null && $subscription->canceled_at > $monthEnd);
                })
                ->count();
        });

        $canceledMonthExpression = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', subscriptions.canceled_at)"
            : "DATE_FORMAT(subscriptions.canceled_at, '%Y-%m')";

        $monthlyCanceled = (clone $base)
            ->whereNotNull('subscriptions.canceled_at')
            ->select([])
            ->selectRaw("$canceledMonthExpression as month, COUNT(*) as total")
            ->groupByRaw($canceledMonthExpression)
            ->pluck('total', 'month');

        return [
            'activeCount' => $activeCount,
            'canceledCount' => $canceledCount,
            'churnRate' => $churnRate,
            'mrr' => $mrr,
            'chartLabels' => $monthLabels,
            'chartData' => $monthly->pluck('total'),
            'mrrChartData' => $monthlyMrr,
            'activeChartData' => $monthlyActive,
            'canceledChartData' => $monthLabels->map(fn (string $month): int => (int) ($monthlyCanceled[$month] ?? 0)),
        ];
    }
}
