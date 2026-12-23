<?php

namespace App\Jobs;

use App\Services\BillingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateInvoiceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(
        public int $subscriptionId
    ) {}

    public function backoff(): array
    {
        return [10, 30, 60];
    }

    public function handle(BillingService $billingService): void
    {
        $billingService->processDuePeriod(
            $this->subscriptionId
        );
    }
}
