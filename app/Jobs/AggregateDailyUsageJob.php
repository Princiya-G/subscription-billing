<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class AggregateDailyUsageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 120;

    public function __construct(
        public int $merchantId,
        public string $usageDate
    ) {}

    public function backoff(): array
    {
        return [10, 30, 60];
    }

    public function handle(): void
    {
        $lastCustomerId = 0;

        while (true) {
            $now = now();

            $customers = DB::table('usage_events')
                ->select('customer_id')
                ->selectRaw('SUM(quantity) as total_usage')
                ->selectRaw('COUNT(*) as total_events')
                ->where('merchant_id', $this->merchantId)
                ->where('usage_date', $this->usageDate)
                ->where('customer_id', '>', $lastCustomerId)
                ->groupBy('customer_id')
                ->orderBy('customer_id')
                ->limit(500)
                ->get();

            if ($customers->isEmpty()) {
                break;
            }

            $rows = [];

            foreach ($customers as $customer) {
                $rows[] = [
                    'merchant_id' => $this->merchantId,
                    'customer_id' => $customer->customer_id,
                    'usage_date' => $this->usageDate,
                    'total_usage' => $customer->total_usage,
                    'total_events' => $customer->total_events,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            DB::table('daily_usage_summaries')->upsert(
                $rows,
                ['customer_id', 'usage_date'],
                [
                    'merchant_id',
                    'total_usage',
                    'total_events',
                    'updated_at',
                ]
            );

            $lastCustomerId = (int) $customers->last()->customer_id;
        }
    }
}
