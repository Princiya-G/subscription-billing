<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
use App\Jobs\AggregateDailyUsageJob;

class UsageAggregationTest extends TestCase
{
    use RefreshDatabase;

    private function createUsageData(): array
    {
        $now = now();

        $merchantId = DB::table('merchants')->insertGetId([
            'name' => 'Test Merchant',
            'slug' => 'test-merchant',
            'email' => 'merchant@test.com',
            'phone' => '9876543210',
            'currency' => 'INR',
            'status' => 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $customerId = DB::table('customers')->insertGetId([
            'merchant_id' => $merchantId,
            'name' => 'Test Customer',
            'email' => 'customer@test.com',
            'phone' => '9876543211',
            'status' => 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return [$merchantId, $customerId];
    }

    public function test_daily_usage_is_aggregated_correctly(): void
    {
        [$merchantId, $customerId] = $this->createUsageData();

        $date = '2026-12-22';

        foreach ([10, 20, 30] as $quantity) {
            DB::table('usage_events')->insert([
                'merchant_id' => $merchantId,
                'customer_id' => $customerId,
                'quantity' => $quantity,
                'event_type' => 'api_call',
                'idempotency_key' => uniqid('test_', true),
                'usage_date' => $date,
                'occurred_at' => $date . ' 10:00:00',
                'created_at' => now(),
            ]);
        }

        $job = new AggregateDailyUsageJob($merchantId, $date);
        $job->handle();

        $summary = DB::table('daily_usage_summaries')
            ->where('merchant_id', $merchantId)
            ->where('customer_id', $customerId)
            ->where('usage_date', $date)
            ->first();

        $this->assertNotNull($summary);
        $this->assertEquals(60, $summary->total_usage);
        $this->assertEquals(3, $summary->total_events);
    }

    public function test_running_aggregation_twice_does_not_duplicate_summary(): void
    {
        [$merchantId, $customerId] = $this->createUsageData();

        $date = '2026-12-22';

        DB::table('usage_events')->insert([
            'merchant_id' => $merchantId,
            'customer_id' => $customerId,
            'quantity' => 50,
            'event_type' => 'api_call',
            'idempotency_key' => 'aggregation_test_001',
            'usage_date' => $date,
            'occurred_at' => $date . ' 10:00:00',
            'created_at' => now(),
        ]);

        $job = new AggregateDailyUsageJob($merchantId, $date);

        $job->handle();
        $job->handle();

        $count = DB::table('daily_usage_summaries')
            ->where('merchant_id', $merchantId)
            ->where('customer_id', $customerId)
            ->where('usage_date', $date)
            ->count();

        $this->assertEquals(1, $count);

        $summary = DB::table('daily_usage_summaries')
            ->where('merchant_id', $merchantId)
            ->where('customer_id', $customerId)
            ->where('usage_date', $date)
            ->first();

        $this->assertEquals(50, $summary->total_usage);
        $this->assertEquals(1, $summary->total_events);
    }
}
