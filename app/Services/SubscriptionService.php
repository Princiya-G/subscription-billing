<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionHistory;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SubscriptionService
{
    public function create(array $data): Subscription
    {
        return DB::transaction(function () use ($data) {

            $customer = Customer::whereKey($data['customer_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Validate merchant ownership.
            if ((int) $customer->merchant_id !== (int) $data['merchant_id']) {
                throw ValidationException::withMessages([
                    'merchant_id' => [
                        'Customer does not belong to this merchant.'
                    ]
                ]);
            }

            $existing = Subscription::where(
                'customer_id',
                $customer->id
            )
                ->where('merchant_id', $customer->merchant_id)
                ->where('status', 'active')
                ->lockForUpdate()
                ->exists();

            if ($existing) {
                throw ValidationException::withMessages([
                    'customer_id' => [
                        'Customer already has an active subscription.'
                    ]
                ]);
            }

            $plan = Plan::whereKey($data['plan_id'])
                ->where('merchant_id', $customer->merchant_id)
                ->where('status', 'active')
                ->firstOrFail();
            $startDate = Carbon::parse($data['starts_at']);

            $periodEnd = match ($plan->billing_cycle) {
                'monthly' => $startDate->copy()->addMonthNoOverflow(),
                'yearly' => $startDate->copy()->addYearNoOverflow(),
                default => throw new \InvalidArgumentException(
                    'Unsupported billing cycle.'
                ),
            };
            $subscription = Subscription::create([
                'merchant_id' => $customer->merchant_id,
                'customer_id' => $customer->id,
                'plan_id' => $plan->id,
                'starts_at' => $data['starts_at'],
                'current_period_start' => $startDate,
                'current_period_end' => $periodEnd,
                'status' => 'active',
            ]);

            SubscriptionHistory::create([
                'subscription_id' => $subscription->id,
                'from_plan_id' => null,
                'to_plan_id' => $plan->id,
                'change_type' => 'initial',
                'effective_at' => $data['starts_at'],
                'proration_amount' => 0,
            ]);

            return $subscription;
        });
    }



    public function changePlan(
        Subscription $subscription,
        array $data
    ): Subscription {
        return DB::transaction(function () use ($subscription, $data) {

            $subscription = Subscription::whereKey($subscription->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Validate merchant ownership.
            if (
                (int) $subscription->merchant_id !==
                (int) $data['merchant_id']
            ) {
                throw ValidationException::withMessages([
                    'merchant_id' => [
                        'Subscription does not belong to this merchant.'
                    ]
                ]);
            }

            if ($subscription->status !== 'active') {
                throw ValidationException::withMessages([
                    'subscription' => [
                        'Only active subscriptions can change plans.'
                    ]
                ]);
            }

            $newPlan = Plan::whereKey($data['plan_id'])
                ->where('merchant_id', $subscription->merchant_id)
                ->where('status', 'active')
                ->firstOrFail();

            if ((int) $subscription->plan_id === (int) $newPlan->id) {
                throw ValidationException::withMessages([
                    'plan_id' => [
                        'This subscription already uses the selected plan.'
                    ]
                ]);
            }

            $effectiveAt = \Carbon\Carbon::parse($data['effective_at']);
            $periodStart = \Carbon\Carbon::parse(
                $subscription->current_period_start
            );
            $periodEnd = \Carbon\Carbon::parse(
                $subscription->current_period_end
            );

            if (
                $effectiveAt->lt($periodStart) ||
                $effectiveAt->gte($periodEnd)
            ) {
                throw ValidationException::withMessages([
                    'effective_at' => [
                        'The effective date must be within the current billing period.'
                    ]
                ]);
            }

            $oldPlan = Plan::findOrFail($subscription->plan_id);

            $changeType = 'change';

            if ($newPlan->base_price > $oldPlan->base_price) {
                $changeType = 'upgrade';
            } elseif ($newPlan->base_price < $oldPlan->base_price) {
                $changeType = 'downgrade';
            }

            SubscriptionHistory::create([
                'subscription_id' => $subscription->id,
                'from_plan_id' => $oldPlan->id,
                'to_plan_id' => $newPlan->id,
                'change_type' => $changeType,
                'effective_at' => $effectiveAt,
                'proration_amount' => 0,
            ]);

            $subscription->update([
                'plan_id' => $newPlan->id,
            ]);

            return $subscription->fresh([
                'customer',
                'plan',
                'histories',
            ]);
        });
    }
}
