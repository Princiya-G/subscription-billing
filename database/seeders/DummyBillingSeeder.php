<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DummyBillingSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $now = now();

            /*
            |--------------------------------------------------------------------------
            | 1. Merchant
            |--------------------------------------------------------------------------
            */

            DB::table('merchants')->updateOrInsert(
                ['slug' => 'demo-billing-merchant'],
                [
                    'name' => 'Demo Billing Merchant',
                    'email' => 'demo@billing.com',
                    'phone' => '9876543210',
                    'currency' => 'INR',
                    'status' => 'active',
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );

            $merchant = DB::table('merchants')
                ->where('slug', 'demo-billing-merchant')
                ->first();

            $merchantId = $merchant->id;

            /*
            |--------------------------------------------------------------------------
            | 2. Subscription Plans
            |--------------------------------------------------------------------------
            */

            $planData = [
                [
                    'name' => 'Starter Plan',
                    'base_price' => 499,
                    'billing_cycle' => 'monthly',
                    'included_usage_units' => 500,
                    'overage_rate_per_unit' => 1.50,
                ],
                [
                    'name' => 'Growth Plan',
                    'base_price' => 999,
                    'billing_cycle' => 'monthly',
                    'included_usage_units' => 1000,
                    'overage_rate_per_unit' => 1.25,
                ],
                [
                    'name' => 'Business Plan',
                    'base_price' => 1999,
                    'billing_cycle' => 'monthly',
                    'included_usage_units' => 2000,
                    'overage_rate_per_unit' => 1.00,
                ],
            ];

            $plans = [];

            foreach ($planData as $plan) {

                DB::table('plans')->updateOrInsert(
                    [
                        'merchant_id' => $merchantId,
                        'name' => $plan['name'],
                    ],
                    array_merge($plan, [
                        'merchant_id' => $merchantId,
                        'status' => 'active',
                        'updated_at' => $now,
                        'created_at' => $now,
                    ])
                );

                $plans[$plan['name']] = DB::table('plans')
                    ->where('merchant_id', $merchantId)
                    ->where('name', $plan['name'])
                    ->value('id');
            }

            /*
            |--------------------------------------------------------------------------
            | 3. Customers
            |--------------------------------------------------------------------------
            */

            $customers = [];

            for ($i = 1; $i <= 20; $i++) {

                $email = "customer{$i}@demo.com";

                DB::table('customers')->updateOrInsert(
                    [
                        'merchant_id' => $merchantId,
                        'email' => $email,
                    ],
                    [
                        'name' => "Demo Customer {$i}",
                        'phone' => '900000' . str_pad($i, 4, '0', STR_PAD_LEFT),
                        'status' => 'active',
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );

                $customers[$i] = DB::table('customers')
                    ->where('merchant_id', $merchantId)
                    ->where('email', $email)
                    ->value('id');
            }

            /*
            |--------------------------------------------------------------------------
            | 4. Active Subscriptions - 15 Customers
            |--------------------------------------------------------------------------
            */

            $periodStart = $now->copy()->startOfMonth();
            $periodEnd = $periodStart->copy()->addMonth();

            for ($i = 1; $i <= 15; $i++) {

                if ($i <= 5) {
                    $planId = $plans['Starter Plan'];
                } elseif ($i <= 10) {
                    $planId = $plans['Growth Plan'];
                } else {
                    $planId = $plans['Business Plan'];
                }

                DB::table('subscriptions')->updateOrInsert(
                    [
                        'merchant_id' => $merchantId,
                        'customer_id' => $customers[$i],
                    ],
                    [
                        'plan_id' => $planId,
                        'starts_at' => $periodStart,
                        'current_period_start' => $periodStart,
                        'current_period_end' => $periodEnd,
                        'ends_at' => null,
                        'cancel_at_period_end' => false,
                        'status' => 'active',
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 5. Usage Events + Daily Usage Summaries
            |--------------------------------------------------------------------------
            */

            $startDate = $now->copy()->startOfDay()->subDays(29);

            for ($i = 1; $i <= 20; $i++) {

                for ($day = 0; $day < 30; $day++) {

                    $date = $startDate->copy()->addDays($day);

                    /*
                     * Customers 1, 2, 3:
                     * First 15 days high usage.
                     * Last 15 days low usage.
                     * These customers will show churn risk.
                     */

                    if ($i <= 3) {
                        $quantity = $day < 15 ? 50 : 5;
                    } elseif ($i <= 5) {
                        $quantity = 40;
                    } elseif ($i <= 10) {
                        $quantity = 50;
                    } elseif ($i <= 15) {
                        $quantity = 60;
                    } else {
                        $quantity = 15;
                    }

                    $dateString = $date->toDateString();

                    $idempotencyKey = "demo-{$customers[$i]}-{$dateString}";

                    $occurredAt = $date->copy()
                        ->setTime(10, 0, 0);

                    /*
                     * Usage Event
                     */

                    DB::table('usage_events')->updateOrInsert(
                        [
                            'customer_id' => $customers[$i],
                            'idempotency_key' => $idempotencyKey,
                        ],
                        [
                            'merchant_id' => $merchantId,
                            'quantity' => $quantity,
                            'event_type' => 'api_request',
                            'usage_date' => $dateString,
                            'occurred_at' => $occurredAt,
                            'metadata' => json_encode([
                                'source' => 'dummy_seeder',
                                'customer_number' => $i,
                            ]),
                            'created_at' => $occurredAt,
                        ]
                    );

                    /*
                     * Daily Usage Summary
                     */

                    DB::table('daily_usage_summaries')->updateOrInsert(
                        [
                            'customer_id' => $customers[$i],
                            'usage_date' => $dateString,
                        ],
                        [
                            'merchant_id' => $merchantId,
                            'total_usage' => $quantity,
                            'total_events' => 1,
                            'updated_at' => $now,
                            'created_at' => $now,
                        ]
                    );
                }
            }

            $this->command->info('Dummy billing data created successfully!');
            $this->command->info('Merchant ID: ' . $merchantId);
            $this->command->info('Customers: 20');
            $this->command->info('Plans: 3');
            $this->command->info('Active Subscriptions: 15');
            $this->command->info('Usage Events: 600');
            $this->command->info('Daily Usage Summaries: 600');
        });
    }
}
