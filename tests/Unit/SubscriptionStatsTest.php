<?php

namespace Tests\Unit;

use App\Models\Customer;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\SubscriptionStats;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class SubscriptionStatsTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_it_calculates_active_subscriptions_mrr_churn_and_monthly_totals(): void
    {
        $pro = Plan::create(['name' => 'Pro', 'price_cents' => 1900]);
        $business = Plan::create(['name' => 'Business', 'price_cents' => 4900]);
        $customer = Customer::factory()->create();

        Subscription::create([
            'customer_id' => $customer->id,
            'plan_id' => $pro->id,
            'status' => 'active',
            'started_at' => now()->subDays(5),
        ]);
        Subscription::create([
            'customer_id' => $customer->id,
            'plan_id' => $business->id,
            'status' => 'active',
            'started_at' => now()->subDays(20),
        ]);
        Subscription::create([
            'customer_id' => $customer->id,
            'plan_id' => $pro->id,
            'status' => 'canceled',
            'started_at' => now()->subDays(35),
            'canceled_at' => now()->subDays(2),
        ]);

        $stats = app(SubscriptionStats::class)->getStats();

        $this->assertSame(2, $stats['activeCount']);
        $this->assertSame(1, $stats['canceledCount']);
        $this->assertSame(33.3, $stats['churnRate']);
        $this->assertEquals(68.0, $stats['mrr']);
        $this->assertSame(
            collect([
                now()->subDays(35)->format('Y-m'),
                now()->subDays(20)->format('Y-m'),
                now()->subDays(5)->format('Y-m'),
            ])->unique()->sort()->values()->all(),
            $stats['chartLabels']->all()
        );
        $this->assertSame(3, $stats['chartData']->sum());
    }

    public function test_it_filters_statistics_by_plan_and_start_date(): void
    {
        $pro = Plan::create(['name' => 'Pro', 'price_cents' => 1900]);
        $business = Plan::create(['name' => 'Business', 'price_cents' => 4900]);
        $customer = Customer::factory()->create();

        foreach ([
            [$pro, 'active', now()->subDays(5)],
            [$pro, 'canceled', now()->subDays(60)],
            [$business, 'active', now()->subDays(5)],
        ] as [$plan, $status, $startedAt]) {
            Subscription::create([
                'customer_id' => $customer->id,
                'plan_id' => $plan->id,
                'status' => $status,
                'started_at' => $startedAt,
                'canceled_at' => $status === 'canceled' ? now()->subDays(2) : null,
            ]);
        }

        $stats = app(SubscriptionStats::class)->getStats($pro->id, 30);

        $this->assertSame(1, $stats['activeCount']);
        $this->assertSame(0, $stats['canceledCount']);
        $this->assertSame(0.0, $stats['churnRate']);
        $this->assertEquals(19.0, $stats['mrr']);
        $this->assertSame(1, $stats['chartData']->sum());
    }

    public function test_it_builds_monthly_mrr_and_active_subscription_series(): void
    {
        Carbon::setTestNow('2026-12-11 12:00:00');

        $pro = Plan::create(['name' => 'Pro', 'price_cents' => 1900]);
        $business = Plan::create(['name' => 'Business', 'price_cents' => 4900]);
        $customer = Customer::factory()->create();

        foreach ([
            [$pro, 'active', '2026-11-15', null],
            [$pro, 'canceled', '2026-11-01', '2026-12-03'],
            [$business, 'active', '2026-12-05', null],
        ] as [$plan, $status, $startedAt, $canceledAt]) {
            Subscription::create([
                'customer_id' => $customer->id,
                'plan_id' => $plan->id,
                'status' => $status,
                'started_at' => $startedAt,
                'canceled_at' => $canceledAt,
            ]);
        }

        $stats = app(SubscriptionStats::class)->getStats();

        $this->assertSame(['2026-11', '2026-12'], $stats['chartLabels']->all());
        $this->assertSame([38.0, 68.0], $stats['mrrChartData']->all());
        $this->assertSame([2, 2], $stats['activeChartData']->all());
        $this->assertSame([0, 1], $stats['canceledChartData']->all());
    }
}
