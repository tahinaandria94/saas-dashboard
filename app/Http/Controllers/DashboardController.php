<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Subscription;
use App\Services\SubscriptionQuery;
use App\Services\SubscriptionStats;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Query\JoinClause;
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
        $metric = $request->query('metric', 'mrr');
        $metric = in_array($metric, ['mrr', 'arr', 'active', 'new', 'canceled'], true) ? $metric : 'mrr';

        $stats = $subscriptionStats->getStats($planId, $days);
        $metricDetails = [
            'mrr' => [
                'label' => 'Revenu mensuel récurrent (MRR)',
                'value' => $stats['mrr'],
                'series' => $stats['mrrChartData'],
                'format' => 'currency',
            ],
            'arr' => [
                'label' => 'Revenu annuel récurrent (ARR)',
                'value' => $stats['mrr'] * 12,
                'series' => $stats['mrrChartData']->map(fn (float $value): float => $value * 12),
                'format' => 'currency',
            ],
            'active' => [
                'label' => 'Abonnements actifs',
                'value' => $stats['activeCount'],
                'series' => $stats['activeChartData'],
                'format' => 'number',
            ],
            'new' => [
                'label' => 'Nouveaux abonnements',
                'value' => $stats['chartData']->sum(),
                'series' => $stats['chartData'],
                'format' => 'number',
            ],
            'canceled' => [
                'label' => 'Résiliations',
                'value' => $stats['canceledCount'],
                'series' => $stats['canceledChartData'],
                'format' => 'number',
            ],
        ];

        $latest = $subscriptionQuery->filtered($planId, $days)
            ->with('customer', 'plan')
            ->latest('started_at')
            ->take(10)
            ->get();

        $activities = $subscriptionQuery->filtered($planId, $days)
            ->with('customer', 'plan')
            ->orderByRaw(
                "CASE WHEN subscriptions.status = 'canceled' AND subscriptions.canceled_at IS NOT NULL
                    THEN subscriptions.canceled_at ELSE subscriptions.created_at END DESC"
            )
            ->take(5)
            ->get()
            ->map(fn (Subscription $subscription): array => [
                'customer' => $subscription->customer->name,
                'plan' => $subscription->plan->name,
                'action' => $subscription->status === 'canceled' ? 'a résilié son abonnement' : 'a rejoint le plan',
                'status' => $subscription->status,
                'date' => $subscription->status === 'canceled' && $subscription->canceled_at
                    ? $subscription->canceled_at
                    : $subscription->created_at,
            ]);

        $topPlans = Plan::query()
            ->leftJoin('subscriptions', function (JoinClause $join) use ($days): void {
                $join->on('subscriptions.plan_id', '=', 'plans.id');

                if ($days > 0) {
                    $join->where('subscriptions.started_at', '>=', now()->subDays($days));
                }
            })
            ->when($planId > 0, fn ($query) => $query->where('plans.id', $planId))
            ->select('plans.id', 'plans.name', 'plans.price_cents')
            ->selectRaw("COUNT(CASE WHEN subscriptions.status = 'active' THEN 1 END) as active_subscriptions")
            ->selectRaw("COALESCE(SUM(CASE WHEN subscriptions.status = 'active' THEN plans.price_cents ELSE 0 END), 0) as monthly_revenue_cents")
            ->groupBy('plans.id', 'plans.name', 'plans.price_cents')
            ->orderByDesc('monthly_revenue_cents')
            ->orderBy('plans.name')
            ->take(5)
            ->get();

        $plans = Plan::orderBy('name')->get();
        $maxPlanRevenue = $topPlans->max('monthly_revenue_cents') ?? 0;
        $chartValue = $metricDetails[$metric]['value'];
        $chartData = $metricDetails[$metric]['series'];
        $chartTitle = $metricDetails[$metric]['label'];
        $chartFormat = $metricDetails[$metric]['format'];
        $newSignupCount = $stats['chartData']->sum();

        return view('dashboard', array_merge(
            $stats,
            compact('latest', 'activities', 'topPlans', 'maxPlanRevenue', 'plans', 'planId', 'days', 'metric', 'chartValue', 'chartData', 'chartTitle', 'chartFormat', 'newSignupCount')
        ));
    }
}
