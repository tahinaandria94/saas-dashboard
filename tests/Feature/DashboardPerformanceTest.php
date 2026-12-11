<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardPerformanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_the_performance_navigation_and_mrr_chart(): void
    {
        $user = User::factory()->create();
        $plan = Plan::create(['name' => 'Pro', 'price_cents' => 1900]);
        $customer = Customer::factory()->create();

        Subscription::create([
            'customer_id' => $customer->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'started_at' => now()->subDays(5),
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Performance')
            ->assertSee('ARR')
            ->assertSee('performanceChart')
            ->assertSee('Nouvelles inscriptions')
            ->assertSee('Meilleures offres')
            ->assertSee('Activité récente')
            ->assertSee('Pro')
            ->assertSee('a rejoint le plan')
            ->assertSee('Revenu mensuel récurrent (MRR)');
    }

    public function test_dashboard_can_switch_the_chart_metric_and_reject_unknown_metrics(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/dashboard?metric=arr')
            ->assertOk()
            ->assertSee('Revenu annuel récurrent (ARR)');

        $this->actingAs($user)
            ->get('/dashboard?metric=unknown')
            ->assertOk()
            ->assertSee('Revenu mensuel récurrent (MRR)');
    }
}
