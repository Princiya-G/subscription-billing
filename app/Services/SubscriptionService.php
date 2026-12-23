<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionHistory;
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

            $subscription = Subscription::create([
                'merchant_id' => $customer->merchant_id,
                'customer_id' => $customer->id,
                'plan_id' => $plan->id,
                'starts_at' => $data['starts_at'],
                'current_period_start' => $data['current_period_start']
                    ?? $data['starts_at'],
                'current_period_end' => $data['current_period_end'],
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
}
