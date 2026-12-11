<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_csv_export_requires_authentication(): void
    {
        $this->get('/subscriptions/export')
            ->assertRedirect('/login');
    }

    public function test_csv_export_contains_filtered_subscription_columns(): void
    {
        $user = User::factory()->create();
        $pro = Plan::create(['name' => 'Pro', 'price_cents' => 1900]);
        $business = Plan::create(['name' => 'Business', 'price_cents' => 4900]);
        $customer = Customer::factory()->create([
            'name' => 'Jean Dupont',
            'email' => 'jean@example.com',
        ]);

        Subscription::create([
            'customer_id' => $customer->id,
            'plan_id' => $pro->id,
            'status' => 'active',
            'started_at' => now()->subDays(5),
        ]);
        Subscription::create([
            'customer_id' => $customer->id,
            'plan_id' => $business->id,
            'status' => 'canceled',
            'started_at' => now()->subDays(60),
            'canceled_at' => now()->subDays(2),
        ]);

        $response = $this->actingAs($user)->get('/subscriptions/export?plan_id='.$pro->id.'&days=30');

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');

        ob_start();
        $response->sendContent();
        $csv = ob_get_clean();

        $this->assertStringContainsString('customer,email,plan,status,started_at', $csv);
        $this->assertStringContainsString('Jean Dupont', $csv);
        $this->assertStringContainsString('jean@example.com', $csv);
        $this->assertStringContainsString('Pro', $csv);
        $this->assertStringContainsString('active', $csv);
        $this->assertStringNotContainsString('Business', $csv);
    }
}
