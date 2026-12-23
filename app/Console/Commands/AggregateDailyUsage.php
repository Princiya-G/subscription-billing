<?php

namespace App\Console\Commands;

use App\Jobs\AggregateDailyUsageJob;
use App\Models\Merchant;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Throwable;

class AggregateDailyUsage extends Command
{
    protected $signature = 'usage:aggregate {date?}';

    protected $description = 'Aggregate daily customer usage';

    public function handle(): int
    {
        $dateInput = $this->argument('date');

        try {
            $date = $dateInput
                ? Carbon::createFromFormat('!Y-m-d', $dateInput)
                : now()->subDay();

            if (!$date || $date->format('Y-m-d') !== $dateInput && $dateInput) {
                throw new \InvalidArgumentException();
            }

            $date = $date->toDateString();
        } catch (Throwable $e) {
            $this->error('Invalid date. Use YYYY-MM-DD format.');

            return self::FAILURE;
        }

        $merchantCount = 0;

        Merchant::query()
            ->where('status', 'active')
            ->select('id')
            ->chunkById(100, function ($merchants) use ($date, &$merchantCount) {
                foreach ($merchants as $merchant) {
                    AggregateDailyUsageJob::dispatch(
                        (int) $merchant->id,
                        $date
                    );

                    $merchantCount++;
                }
            });

        $this->info(
            "Usage aggregation jobs dispatched for {$date}. Merchants: {$merchantCount}"
        );

        return self::SUCCESS;
    }
}
