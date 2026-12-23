<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class UsageService
{
    public function record(array $data, string $idempotencyKey): array
    {
        $occurredAt = Carbon::parse($data['occurred_at']);

        $inserted = DB::table('usage_events')->insertOrIgnore([
            'merchant_id' => $data['merchant_id'],
            'customer_id' => $data['customer_id'],
            'quantity' => $data['quantity'],
            'event_type' => $data['event_type'],
            'idempotency_key' => $idempotencyKey,
            'usage_date' => $occurredAt->toDateString(),
            'occurred_at' => $occurredAt,
            'metadata' => isset($data['metadata'])
                ? json_encode($data['metadata'])
                : null,
            'created_at' => now(),
        ]);

        if ($inserted === 0) {
            return [
                'success' => true,
                'duplicate' => true,
                'message' => 'Usage event already recorded.',
            ];
        }

        return [
            'success' => true,
            'duplicate' => false,
            'message' => 'Usage event recorded successfully.',
        ];
    }
}
