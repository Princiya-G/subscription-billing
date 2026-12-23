<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
use App\Services\UsageService;

class UsageIdempotencyTest extends TestCase
{
    use RefreshDatabase;

    private function createUsageData(): array
    {
        $now = now();

        $merchantId = DB::table('merchants')->insertGetId([
            'name' => 'Test Merchant',
            'slug' => 'idempotency-merchant',
            'email' => 'merchant-idem@test.com',
            'phone' => '9876543210',
            'currency' => 'INR',
            'status' => 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $customerId = DB::table('customers')->insertGetId([
            'merchant_id' => $merchantId,
            'name' => 'Test Customer',
            'email' => 'customer-idem@test.com',
            'phone' => '9876543211',
            'status' => 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return [$merchantId, $customerId];
    }

    public function test_duplicate_idempotency_key_does_not_create_duplicate_event(): void
    {
        [$merchantId, $customerId] = $this->createUsageData();

        $service = app(UsageService::class);

        $data = [
            'merchant_id' => $merchantId,
            'customer_id' => $customerId,
            'quantity' => 100,
            'event_type' => 'api_call',
            'occurred_at' => now()->toDateTimeString(),
            'metadata' => ['source' => 'test'],
        ];

        $service->record($data, 'idem_test_001');
        $service->record($data, 'idem_test_001');

        $count = DB::table('usage_events')
            ->where('customer_id', $customerId)
            ->where('idempotency_key', 'idem_test_001')
            ->count();

        $this->assertEquals(1, $count);
    }

    public function test_different_idempotency_keys_create_separate_events(): void
    {
        [$merchantId, $customerId] = $this->createUsageData();

        $service = app(UsageService::class);

        $data = [
            'merchant_id' => $merchantId,
            'customer_id' => $customerId,
            'quantity' => 50,
            'event_type' => 'api_call',
            'occurred_at' => now()->toDateTimeString(),
            'metadata' => ['source' => 'test'],
        ];

        $service->record($data, 'idem_test_002');
        $service->record($data, 'idem_test_003');

        $count = DB::table('usage_events')
            ->where('customer_id', $customerId)
            ->count();

        $this->assertEquals(2, $count);
    }

    public function test_duplicate_request_does_not_change_original_quantity(): void
    {
        [$merchantId, $customerId] = $this->createUsageData();

        $service = app(UsageService::class);

        $data = [
            'merchant_id' => $merchantId,
            'customer_id' => $customerId,
            'quantity' => 100,
            'event_type' => 'api_call',
            'occurred_at' => now()->toDateTimeString(),
            'metadata' => ['source' => 'test'],
        ];

        $service->record($data, 'idem_test_004');

        $duplicateData = $data;
        $duplicateData['quantity'] = 500;

        $service->record($duplicateData, 'idem_test_004');

        $event = DB::table('usage_events')
            ->where('customer_id', $customerId)
            ->where('idempotency_key', 'idem_test_004')
            ->first();

        $this->assertNotNull($event);
        $this->assertEquals(100, $event->quantity);
    }
}
