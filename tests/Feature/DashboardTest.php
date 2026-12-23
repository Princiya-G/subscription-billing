<?php

namespace Tests\Feature;

use App\Models\Merchant;
use App\Models\Customer;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Fixed date for predictable dashboard calculations.
        Carbon::setTestNow('2026-12-23 12:00:00');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function createMerchant(string $name = 'Test Merchant'): Merchant
    {
        return Merchant::create([
            'name' => $name,
            'slug' => strtolower(str_replace(' ', '-', $name)),
            'email' => strtolower(str_replace(' ', '', $name)) . '@test.com',
            'currency' => 'INR',
            'status' => 'active',
        ]);
    }

    private function createCustomer(
        Merchant $merchant,
        string $name,
        string $email
    ): Customer {
        return Customer::create([
            'merchant_id' => $merchant->id,
            'name' => $name,
            'email' => $email,
            'status' => 'active',
        ]);
    }

    private function createPlan(Merchant $merchant): Plan
    {
        return Plan::create([
            'merchant_id' => $merchant->id,
            'name' => 'Growth Plan',
            'base_price' => 1000,
            'billing_cycle' => 'monthly',
            'included_usage_units' => 1000,
            'overage_rate_per_unit' => 2,
            'status' => 'active',
        ]);
    }

    private function createDailySummary(
        Merchant $merchant,
        Customer $customer,
        string $date,
        int $usage
    ): void {
        DB::table('daily_usage_summaries')->insert([
            'merchant_id' => $merchant->id,
            'customer_id' => $customer->id,
            'usage_date' => $date,
            'total_usage' => $usage,
            'total_events' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createUsageEvent(
        Merchant $merchant,
        Customer $customer,
        string $date,
        int $quantity
    ): void {
        DB::table('usage_events')->insert([
            'merchant_id' => $merchant->id,
            'customer_id' => $customer->id,
            'quantity' => $quantity,
            'event_type' => 'api_request',
            'idempotency_key' => uniqid('dashboard_', true),
            'usage_date' => $date,
            'occurred_at' => $date . ' 10:00:00',
            'created_at' => now(),
        ]);
    }

    /**
     * Test 1:
     * Dashboard returns only top 5 usage customers.
     */
    public function test_dashboard_returns_top_five_usage_customers(): void
    {
        $merchant = $this->createMerchant();

        $usages = [100, 500, 300, 900, 200, 700];

        foreach ($usages as $index => $usage) {

            $customer = $this->createCustomer(
                $merchant,
                'Customer ' . ($index + 1),
                'customer' . ($index + 1) . '@test.com'
            );

            $this->createDailySummary(
                $merchant,
                $customer,
                '2026-12-10',
                $usage
            );
        }

        $response = $this->getJson(
            "/api/merchants/{$merchant->id}/dashboard"
        );

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(
                5,
                'data.top_usage_customers'
            );

        $topCustomers = $response->json(
            'data.top_usage_customers'
        );

        $actualUsages = array_map(
            fn ($customer) => (int) $customer['total_usage'],
            $topCustomers
        );

        $this->assertEquals(
            [900, 700, 500, 300, 200],
            $actualUsages
        );
    }

    /**
     * Test 2:
     * Projected overage revenue is calculated correctly.
     */
    public function test_dashboard_calculates_projected_overage_revenue(): void
    {
        $merchant = $this->createMerchant();

        $customer = $this->createCustomer(
            $merchant,
            'John Customer',
            'john@test.com'
        );

        $plan = $this->createPlan($merchant);

        Subscription::create([
            'merchant_id' => $merchant->id,
            'customer_id' => $customer->id,
            'plan_id' => $plan->id,
            'starts_at' => '2026-12-23 00:00:00',
            'current_period_start' => '2026-12-23 00:00:00',
            'current_period_end' => '2026-12-24 00:00:00',
            'status' => 'active',
        ]);

        // Half a day has elapsed.
        // Usage so far = 600.
        // Projected usage = 600 / 0.5 = 1200.
        // Included units = 1000.
        // Extra units = 200.
        // Overage rate = Rs.2.
        // Projected revenue = Rs.400.

        $this->createUsageEvent(
            $merchant,
            $customer,
            '2026-12-23',
            600
        );

        $response = $this->getJson(
            "/api/merchants/{$merchant->id}/dashboard"
        );

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath(
                'data.projected_overage_revenue',
                400
            );
    }

    /**
     * Test 3:
     * Customers with more than 50% usage reduction
     * are identified as churn risks.
     */
    public function test_dashboard_identifies_churn_risk_customers(): void
    {
        $merchant = $this->createMerchant();

        $customer = $this->createCustomer(
            $merchant,
            'Churn Risk Customer',
            'churn@test.com'
        );

        // Previous month usage = 100.
        // Current month usage = 40.
        // Usage reduction = 60%.

        $this->createDailySummary(
            $merchant,
            $customer,
            '2026-11-10',
            100
        );

        $this->createDailySummary(
            $merchant,
            $customer,
            '2026-12-10',
            40
        );

        $response = $this->getJson(
            "/api/merchants/{$merchant->id}/dashboard"
        );

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(
                1,
                'data.churn_risk_customers'
            )
            ->assertJsonPath(
                'data.churn_risk_customers.0.customer_name',
                'Churn Risk Customer'
            )
            ->assertJsonPath(
                'data.churn_risk_customers.0.last_month_usage',
                100
            )
            ->assertJsonPath(
                'data.churn_risk_customers.0.current_month_usage',
                40
            )
            ->assertJsonPath(
                'data.churn_risk_customers.0.usage_drop_percentage',
                60
            );
    }

    /**
     * Test 4:
     * Dashboard must not return another merchant's data.
     */
    public function test_dashboard_does_not_return_other_merchant_data(): void
    {
        $merchantA = $this->createMerchant('Merchant A');

        $merchantB = $this->createMerchant('Merchant B');

        $customerA = $this->createCustomer(
            $merchantA,
            'Merchant A Customer',
            'customer-a@test.com'
        );

        $customerB = $this->createCustomer(
            $merchantB,
            'Merchant B Customer',
            'customer-b@test.com'
        );

        $this->createDailySummary(
            $merchantA,
            $customerA,
            '2026-12-10',
            100
        );

        $this->createDailySummary(
            $merchantB,
            $customerB,
            '2026-12-10',
            9999
        );

        $response = $this->getJson(
            "/api/merchants/{$merchantA->id}/dashboard"
        );

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(
                1,
                'data.top_usage_customers'
            )
            ->assertJsonPath(
                'data.top_usage_customers.0.customer_name',
                'Merchant A Customer'
            );
    }
}
