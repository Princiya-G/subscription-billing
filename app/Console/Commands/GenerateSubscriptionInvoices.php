<?php

namespace App\Console\Commands;

use App\Jobs\GenerateInvoiceJob;
use App\Models\Subscription;
use Illuminate\Console\Command;

class GenerateSubscriptionInvoices extends Command
{
    protected $signature = 'billing:generate-invoices';

    protected $description = 'Generate invoices for subscriptions';

    public function handle(): int
    {
        Subscription::query()
            ->whereIn('status', ['active'])
            ->where('current_period_end', '<=', now())
            ->select('id')
            ->chunkById(100, function ($subscriptions) {

                foreach ($subscriptions as $subscription) {
                    GenerateInvoiceJob::dispatch($subscription->id);
                }
            });

        $this->info('Invoice generation jobs dispatched.');

        return self::SUCCESS;
    }
}
