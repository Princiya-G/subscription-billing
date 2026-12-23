<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class BillingService
{
    public function __construct(
        private PlanCacheService $planCache
    ) {}

    public function generate(Subscription $subscription): Invoice
    {
        return DB::transaction(function () use ($subscription) {

            $subscription = Subscription::query()
                ->with(['merchant', 'customer', 'plan'])
                ->lockForUpdate()
                ->findOrFail($subscription->id);
            if ($subscription->status !== 'active') {
                throw new RuntimeException(
                    'Only active subscriptions can generate invoices.'
                );
            }
            $periodStart = Carbon::parse(
                $subscription->current_period_start
            );

            $periodEnd = Carbon::parse(
                $subscription->current_period_end
            );

            if ($periodEnd->lessThanOrEqualTo($periodStart)) {
                throw new RuntimeException('Invalid billing period.');
            }

            // Prevent duplicate invoices for the same billing period.
            $existing = Invoice::where(
                'subscription_id',
                $subscription->id
            )
                ->whereDate(
                    'billing_period_start',
                    $periodStart->toDateString()
                )
                ->whereDate(
                    'billing_period_end',
                    $periodEnd->toDateString()
                )
                ->first();

            if ($existing) {
                return $existing->load('items');
            }

            $actualStart = Carbon::parse($subscription->starts_at);

            $chargeStart = $actualStart->greaterThan($periodStart)
                ? $actualStart->copy()
                : $periodStart->copy();

            if ($chargeStart->greaterThanOrEqualTo($periodEnd)) {
                throw new RuntimeException(
                    'Subscription start must be before billing period end.'
                );
            }

            // Fetch plan changes during this billing period.
            $histories = $subscription->histories()
                ->with(['toPlan'])
                ->where('change_type', '!=', 'initial')
                ->where('effective_at', '>', $chargeStart)
                ->where('effective_at', '<', $periodEnd)
                ->orderBy('effective_at')
                ->get();

            // Find the plan active at the start of the period.
            $initialHistory = $subscription->histories()
                ->with('toPlan')
                ->where('effective_at', '<=', $chargeStart)
                ->orderByDesc('effective_at')
                ->first();

            $currentPlan = $initialHistory?->toPlan
                ?? $subscription->plan;

            if (!$currentPlan) {
                throw new RuntimeException('Billing plan not found.');
            }

            $segments = [];
            $segmentStart = $chargeStart->copy();

            foreach ($histories as $history) {

                $changeAt = Carbon::parse($history->effective_at);

                if (!$history->toPlan) {
                    throw new RuntimeException(
                        'Plan change history has no associated plan.'
                    );
                }

                if ($changeAt->greaterThan($segmentStart)) {
                    $segments[] = [
                        'plan' => $currentPlan,
                        'start' => $segmentStart->copy(),
                        'end' => $changeAt->copy(),
                    ];
                }

                $currentPlan = $history->toPlan;
                $segmentStart = $changeAt;
            }

            $segments[] = [
                'plan' => $currentPlan,
                'start' => $segmentStart->copy(),
                'end' => $periodEnd->copy(),
            ];

            $periodSeconds = $periodStart->diffInSeconds($periodEnd);

            $baseAmount = 0;
            $overageAmount = 0;
            $items = [];

            foreach ($segments as $segment) {

                // Get plan pricing from cache.
                $plan = $this->planCache->getPlan(
                    (int) $segment['plan']->id
                );

                if (!$plan) {
                    throw new RuntimeException('Billing plan not found.');
                }

                $seconds = $segment['start']->diffInSeconds(
                    $segment['end']
                );

                $fraction = $seconds / $periodSeconds;

                // Prorated base amount.
                $segmentBase = round(
                    (float) $plan->base_price * $fraction,
                    2
                );

                // Prorated included usage units.
                $includedUnits = floor(
                    (int) $plan->included_usage_units * $fraction
                );

                // Get usage for this customer's plan segment.
                $usage = DB::table('usage_events')
                    ->where('merchant_id', $subscription->merchant_id)
                    ->where('customer_id', $subscription->customer_id)
                    ->where('occurred_at', '>=', $segment['start'])
                    ->where('occurred_at', '<', $segment['end'])
                    ->sum('quantity');

                $actualUsage = (float) $usage;

                $extraUnits = max(
                    0,
                    $actualUsage - $includedUnits
                );

                // Calculate overage.
                $segmentOverage = round(
                    $extraUnits * (float) $plan->overage_rate_per_unit,
                    2
                );

                $baseAmount += $segmentBase;
                $overageAmount += $segmentOverage;

                // Common pricing snapshot for this segment.
                $snapshot = [
                    'plan_id' => $plan->id,
                    'plan_name' => $plan->name,
                    'plan_base_price' => $plan->base_price,
                    'included_usage_units' => $plan->included_usage_units,
                    'overage_rate_per_unit' => $plan->overage_rate_per_unit,
                    'actual_usage_units' => $actualUsage,
                    'included_units_applied' => $includedUnits,
                ];

                // Base fee item.
                $items[] = array_merge($snapshot, [
                    'description' => $plan->name . ' - Base charge',
                    'item_type' => 'base_fee',
                    'quantity' => 1,
                    'unit_price' => $segmentBase,
                    'amount' => $segmentBase,
                ]);

                // Overage item.
                if ($segmentOverage > 0) {

                    $items[] = array_merge($snapshot, [
                        'description' => $plan->name . ' - Overage',
                        'item_type' => 'overage',
                        'quantity' => $extraUnits,
                        'unit_price' => $plan->overage_rate_per_unit,
                        'amount' => $segmentOverage,
                    ]);
                }
            }

            $baseAmount = round($baseAmount, 2);
            $overageAmount = round($overageAmount, 2);

            // Proration is already represented by the plan segments.
            $prorationAmount = 0;

            $subtotal = round(
                $baseAmount + $overageAmount + $prorationAmount,
                2
            );

            $taxAmount = 0;

            $totalAmount = round(
                $subtotal + $taxAmount,
                2
            );

            $invoice = Invoice::create([
                'merchant_id' => $subscription->merchant_id,
                'customer_id' => $subscription->customer_id,
                'subscription_id' => $subscription->id,
                'invoice_number' => 'INV-' . strtoupper(Str::ulid()),
                'billing_period_start' => $periodStart->toDateString(),
                'billing_period_end' => $periodEnd->toDateString(),
                'base_amount' => $baseAmount,
                'overage_amount' => $overageAmount,
                'proration_amount' => $prorationAmount,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'currency' => $subscription->merchant->currency,
                'status' => 'issued',
                'issued_at' => now(),
                'due_at' => now()->addDays(7),
            ]);

            // Save invoice items with pricing snapshots.
            foreach ($items as $item) {
                $invoice->items()->create($item);
            }

            return $invoice->load('items');
        });
    }
    public function processDuePeriod(int $subscriptionId): ?Invoice
{
    return DB::transaction(function () use ($subscriptionId) {

        $subscription = Subscription::query()
            ->with(['plan'])
            ->lockForUpdate()
            ->findOrFail($subscriptionId);

        // Skip subscriptions that are not active.
        if ($subscription->status !== 'active') {
            return null;
        }

        $periodStart = Carbon::parse(
            $subscription->current_period_start
        );

        $periodEnd = Carbon::parse(
            $subscription->current_period_end
        );

        // Process only completed billing periods.
        if ($periodEnd->isFuture()) {
            return null;
        }

        // Generate invoice for the completed period.
        // Existing duplicate invoice protection remains active.
        $invoice = $this->generate($subscription);

        // If cancellation is scheduled, cancel after final invoice.
        if ($subscription->cancel_at_period_end) {

            $subscription->update([
                'status' => 'cancelled',
                'ends_at' => $periodEnd,
            ]);

            return $invoice;
        }

        // Calculate the next billing period.
        $nextPeriodEnd = match ($subscription->plan->billing_cycle) {

            'monthly' => $periodEnd->copy()->addMonthNoOverflow(),

            'yearly' => $periodEnd->copy()->addYearNoOverflow(),

            default => throw new RuntimeException(
                'Unsupported subscription billing cycle.'
            ),
        };

        // Advance subscription to the next billing period.
        $subscription->update([
            'current_period_start' => $periodEnd,
            'current_period_end' => $nextPeriodEnd,
        ]);

        return $invoice;
    });
}
}
