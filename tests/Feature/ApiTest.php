<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_routes_require_sanctum_authentication(): void
    {
        $this->getJson('/api/customers')->assertUnauthorized();
        $this->getJson('/api/stats')->assertUnauthorized();
    }

    public function test_api_customer_creation_validation_and_crud(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/customers', ['name' => ''])->assertUnprocessable();

        $created = $this->postJson('/api/customers', [
            'name' => 'API Client',
            'email' => 'api@example.com',
            'company' => 'API Company',
        ]);

        $created->assertCreated();
        $customerId = $created->json('data.id');

        $this->getJson("/api/customers/$customerId")
            ->assertOk()
            ->assertJsonPath('data.email', 'api@example.com');

        $this->patchJson("/api/customers/$customerId", [
            'company' => 'Updated Company',
        ])
            ->assertOk()
            ->assertJsonPath('data.company', 'Updated Company');

        $this->deleteJson("/api/customers/$customerId")
            ->assertNoContent();
        $this->assertDatabaseMissing('customers', ['id' => $customerId]);
    }

    public function test_api_stats_support_plan_and_days_filters(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $plan = Plan::create(['name' => 'Pro', 'price_cents' => 1900]);
        $customer = Customer::factory()->create();

        Subscription::create([
            'customer_id' => $customer->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'started_at' => now()->subDays(5),
        ]);

        $this->getJson('/api/stats?plan_id='.$plan->id.'&days=30')
            ->assertOk()
            ->assertJsonPath('activeCount', 1)
            ->assertJsonPath('mrr', 19);

        $this->getJson('/api/stats?days=1')
            ->assertOk()
            ->assertJsonPath('activeCount', 0);
    }
}
