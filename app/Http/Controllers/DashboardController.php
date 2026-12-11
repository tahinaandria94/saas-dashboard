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

        $plans = Plan::orderBy('name')->get();
        $chartValue = $metricDetails[$metric]['value'];
        $chartData = $metricDetails[$metric]['series'];
        $chartTitle = $metricDetails[$metric]['label'];
        $chartFormat = $metricDetails[$metric]['format'];

        return view('dashboard', array_merge(
            $stats,
            compact('latest', 'plans', 'planId', 'days', 'metric', 'chartValue', 'chartData', 'chartTitle', 'chartFormat')
        ));
    }
}
