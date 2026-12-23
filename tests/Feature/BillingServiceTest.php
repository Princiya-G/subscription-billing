<?php

namespace Tests\Feature;

use App\Models\Merchant;
use App\Models\Customer;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\UsageEvent;
use App\Models\SubscriptionHistory;
use App\Services\BillingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BillingServiceTest extends TestCase
{
    use RefreshDatabase;

    private function createBillingData(): array
    {
        $merchant = Merchant::create([
            'name' => 'Test Merchant',
            'slug' => 'test-merchant',
            'email' => 'merchant@test.com',
            'currency' => 'INR',
            'status' => 'active',
        ]);

        $customer = Customer::create([
            'merchant_id' => $merchant->id,
            'name' => 'Test Customer',
            'email' => 'customer@test.com',
            'status' => 'active',
        ]);

        $plan = Plan::create([
            'merchant_id' => $merchant->id,
            'name' => 'Growth Plan',
            'base_price' => 1000,
            'billing_cycle' => 'monthly',
            'included_usage_units' => 1000,
            'overage_rate_per_unit' => 2,
            'status' => 'active',
        ]);

        $subscription = Subscription::create([
            'merchant_id' => $merchant->id,
            'customer_id' => $customer->id,
            'plan_id' => $plan->id,
            'starts_at' => '2026-12-01 00:00:00',
            'current_period_start' => '2026-12-01 00:00:00',
            'current_period_end' => '2027-01-01 00:00:00',
            'status' => 'active',
        ]);

        return compact(
            'merchant',
            'customer',
            'plan',
            'subscription'
        );
    }

    public function test_base_price_is_calculated_correctly(): void
    {
        $data = $this->createBillingData();

        $invoice = app(BillingService::class)
            ->generate($data['subscription']);

        $this->assertEquals(1000, $invoice->base_amount);
        $this->assertEquals(0, $invoice->overage_amount);
        $this->assertEquals(1000, $invoice->total_amount);
    }

    public function test_overage_amount_is_calculated_correctly(): void
    {
        $data = $this->createBillingData();

        UsageEvent::create([
            'merchant_id' => $data['merchant']->id,
            'customer_id' => $data['customer']->id,
            'quantity' => 1500,
            'event_type' => 'api_call',
            'idempotency_key' => 'billing-test-001',
            'usage_date' => '2026-12-15',
            'occurred_at' => '2026-12-15 10:00:00',
        ]);

        $invoice = app(BillingService::class)
            ->generate($data['subscription']);

        // 1500 - 1000 included = 500 extra units.
        // 500 * Rs.2 = Rs.1000.

        $this->assertEquals(1000, $invoice->base_amount);
        $this->assertEquals(1000, $invoice->overage_amount);
        $this->assertEquals(2000, $invoice->total_amount);
    }

    public function test_duplicate_invoice_is_not_created(): void
    {
        $data = $this->createBillingData();

        $service = app(BillingService::class);

        $invoice1 = $service->generate($data['subscription']);
        $invoice2 = $service->generate($data['subscription']);

        $this->assertEquals($invoice1->id, $invoice2->id);

        $this->assertDatabaseCount('invoices', 1);
    }


    public function test_mid_cycle_subscription_start_is_prorated_correctly(): void
    {
        $data = $this->createBillingData();

        // Subscription starts halfway through the billing cycle.
        $data['subscription']->update([
            'starts_at' => '2026-12-16 00:00:00',
        ]);

        $invoice = app(BillingService::class)
            ->generate($data['subscription']->fresh());

        // December 16 to January 1 = 16 days.
        // Billing cycle = 31 days.
        // 1000 * (16 / 31) = 516.13

        $this->assertEquals(516.13, (float) $invoice->base_amount);
        $this->assertEquals(0, (float) $invoice->overage_amount);
        $this->assertEquals(516.13, (float) $invoice->total_amount);
    }


    public function test_plan_change_during_cycle_is_prorated_correctly(): void
    {
        $data = $this->createBillingData();

        $subscription = $data['subscription'];

        // Create Enterprise Plan
        $newPlan = Plan::create([
            'merchant_id' => $data['merchant']->id,
            'name' => 'Enterprise Plan',
            'base_price' => 2000,
            'billing_cycle' => 'monthly',
            'included_usage_units' => 2000,
            'overage_rate_per_unit' => 1,
            'status' => 'active',
        ]);

        // Initial plan history: December 1
        SubscriptionHistory::create([
            'subscription_id' => $subscription->id,
            'from_plan_id' => null,
            'to_plan_id' => $data['plan']->id,
            'change_type' => 'initial',
            'effective_at' => '2026-12-01 00:00:00',
            'proration_amount' => 0,
        ]);

        // Plan upgrade: December 16
        SubscriptionHistory::create([
            'subscription_id' => $subscription->id,
            'from_plan_id' => $data['plan']->id,
            'to_plan_id' => $newPlan->id,
            'change_type' => 'upgrade',
            'effective_at' => '2026-12-16 00:00:00',
            'proration_amount' => 0,
        ]);

        // Update current subscription plan
        $subscription->update([
            'plan_id' => $newPlan->id,
        ]);

        // Generate invoice
        $invoice = app(BillingService::class)
            ->generate($subscription->fresh());

        // Old plan: 1000 * 15 / 31 = 483.87
        // New plan: 2000 * 16 / 31 = 1032.26
        // Total = 1516.13

        $this->assertEquals(
            1516.13,
            (float) $invoice->base_amount
        );

        $this->assertEquals(
            0,
            (float) $invoice->overage_amount
        );

        $this->assertEquals(
            1516.13,
            (float) $invoice->total_amount
        );

        $this->assertDatabaseCount('invoice_items', 2);
    }



    public function test_invoice_item_stores_pricing_snapshot_correctly(): void
    {
        $data = $this->createBillingData();

        // Generate invoice.
        $invoice = app(BillingService::class)
            ->generate($data['subscription']);

        // Get invoice item.
        $item = $invoice->items()
            ->where('item_type', 'base_fee')
            ->firstOrFail();

        // Verify pricing snapshot.
        $this->assertEquals(
            $data['plan']->id,
            $item->plan_id
        );

        $this->assertEquals(
            'Growth Plan',
            $item->plan_name
        );

        $this->assertEquals(
            1000,
            (float) $item->plan_base_price
        );

        $this->assertEquals(
            1000,
            (int) $item->included_usage_units
        );

        $this->assertEquals(
            2,
            (float) $item->overage_rate_per_unit
        );

        $this->assertEquals(
            0,
            (float) $item->actual_usage_units
        );

        $this->assertEquals(
            1000,
            (float) $item->included_units_applied
        );

        // Change original plan pricing.
        $data['plan']->update([
            'name' => 'Updated Growth Plan',
            'base_price' => 1500,
            'included_usage_units' => 2000,
            'overage_rate_per_unit' => 3,
        ]);

        // Refresh invoice item from database.
        $item->refresh();

        // Verify old invoice snapshot remains unchanged.
        $this->assertEquals('Growth Plan', $item->plan_name);

        $this->assertEquals(
            1000,
            (float) $item->plan_base_price
        );

        $this->assertEquals(
            1000,
            (int) $item->included_usage_units
        );

        $this->assertEquals(
            2,
            (float) $item->overage_rate_per_unit
        );

        // Invoice amount must also remain unchanged.
        $this->assertEquals(
            1000,
            (float) $invoice->fresh()->total_amount
        );
    }
}
