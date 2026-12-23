<?php

namespace App\Console\Commands;

use App\Jobs\AggregateDailyUsageJob;
use App\Models\Merchant;
use Illuminate\Console\Command;

class AggregateDailyUsage extends Command
{
    protected $signature = 'usage:aggregate {date?}';

    protected $description = 'Aggregate daily customer usage';

    public function handle(): int
    {
        $date = $this->argument('date') ?? now()->toDateString();

        Merchant::query()
            ->where('status', 'active')
            ->select('id')
            ->chunkById(100, function ($merchants) use ($date) {
                foreach ($merchants as $merchant) {
                    AggregateDailyUsageJob::dispatch(
                        $merchant->id,
                        $date
                    );
                }
            });

        $this->info("Usage aggregation jobs dispatched for {$date}");

        return self::SUCCESS;
    }
}
