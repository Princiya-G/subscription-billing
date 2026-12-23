<?php

namespace Tests\Feature;

use App\Models\Merchant;
use App\Models\Customer;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    private function createInvoice(string $status = 'issued'): array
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
            'starts_at' => now()->startOfMonth(),
            'current_period_start' => now()->startOfMonth(),
            'current_period_end' => now()->addMonth()->startOfMonth(),
            'status' => 'active',
        ]);

        $invoice = Invoice::create([
            'merchant_id' => $merchant->id,
            'customer_id' => $customer->id,
            'subscription_id' => $subscription->id,
            'invoice_number' => 'INV-TEST-001',
            'billing_period_start' => now()->startOfMonth(),
            'billing_period_end' => now()->endOfMonth(),
            'base_amount' => 1000,
            'overage_amount' => 0,
            'proration_amount' => 0,
            'subtotal' => 1000,
            'tax_amount' => 0,
            'total_amount' => 1000,
            'currency' => 'INR',
            'status' => $status,
            'issued_at' => now(),
            'due_at' => now()->addDays(7),
        ]);

        return compact(
            'merchant',
            'customer',
            'plan',
            'subscription',
            'invoice'
        );
    }

    public function test_partial_payment_can_be_recorded(): void
    {
        $data = $this->createInvoice();

        $response = $this->postJson(
            "/api/invoices/{$data['invoice']->id}/payments",
            [
                'merchant_id' => $data['merchant']->id,
                'amount' => 400,
                'payment_method' => 'upi',
            ]
        );

        $response->assertSuccessful();

        $this->assertDatabaseHas('payments', [
            'invoice_id' => $data['invoice']->id,
            'amount' => 400,
        ]);

        $this->assertDatabaseHas('invoices', [
            'id' => $data['invoice']->id,
            'status' => 'issued',
        ]);
    }

    public function test_full_payment_marks_invoice_as_paid(): void
    {
        $data = $this->createInvoice();

        $response = $this->postJson(
            "/api/invoices/{$data['invoice']->id}/payments",
            [
                'merchant_id' => $data['merchant']->id,
                'amount' => 1000,
                'payment_method' => 'bank_transfer',
            ]
        );

        $response->assertSuccessful();

        $this->assertDatabaseHas('invoices', [
            'id' => $data['invoice']->id,
            'status' => 'paid',
        ]);

        $this->assertNotNull($data['invoice']->fresh()->paid_at);
    }

    public function test_overpayment_is_rejected(): void
    {
        $data = $this->createInvoice();

        $response = $this->postJson(
            "/api/invoices/{$data['invoice']->id}/payments",
            [
                'merchant_id' => $data['merchant']->id,
                'amount' => 1200,
                'payment_method' => 'cash',
            ]
        );

        $response->assertUnprocessable();

        $this->assertDatabaseCount('payments', 0);
    }

    public function test_payment_for_draft_invoice_is_rejected(): void
    {
        $data = $this->createInvoice('draft');

        $response = $this->postJson(
            "/api/invoices/{$data['invoice']->id}/payments",
            [
                'merchant_id' => $data['merchant']->id,
                'amount' => 500,
                'payment_method' => 'cash',
            ]
        );

        $response->assertUnprocessable();

        $this->assertDatabaseCount('payments', 0);
    }

    public function test_payment_history_returns_recorded_payments(): void
    {
        $data = $this->createInvoice();

        Payment::create([
            'invoice_id' => $data['invoice']->id,
            'amount' => 300,
            'payment_method' => 'upi',
            'paid_at' => now(),
        ]);

        $response = $this->getJson(
            "/api/invoices/{$data['invoice']->id}/payments?merchant_id={$data['merchant']->id}"
        );

        $response->assertSuccessful();

        $response->assertJsonPath('total_paid', 300);
    }
}
